<?php

namespace MrJohnMain\Nina\Tests\Feature;

use MrJohnMain\Nina\Library\Widget;
use MrJohnMain\Nina\Models\Poll;
use MrJohnMain\Nina\Tests\FeatureTestCase;
use MrJohnMain\Nina\Widgets\Poll as PollWidget;

/**
 * Voting with Widget::poll(), and polls in the admin area
 */
class PollTest extends FeatureTestCase
{
    private const INERTIA = ['X-Inertia' => 'true', 'X-Requested-With' => 'XMLHttpRequest', 'Accept' => 'text/html, application/xhtml+xml'];

    private function poll(array $attributes = []): Poll
    {
        $poll = Poll::create($attributes + ['name' => 'Colour', 'reference' => 'colour', 'question' => 'Which colour?', 'active' => true]);
        $poll->syncOptions("Red\nGreen\nBlue");

        return $poll;
    }

    private function option(Poll $poll, string $name): int
    {
        return $poll->options()->where('name', $name)->value('id');
    }

    private function vote(Poll $poll, string $name, ?string $cookie = null)
    {
        $request = $cookie ? $this->withCookie(PollWidget::COOKIE, $cookie) : $this;

        return $request->post('/widget/poll/'.$poll->id, ['option' => $this->option($poll, $name)], ['X-Requested-With' => 'XMLHttpRequest', 'Accept' => 'text/html']);
    }

    // Showing

    public function test_the_widget_asks_the_question_with_each_answer(): void
    {
        $this->poll();

        $html = Widget::poll('colour');

        $this->assertTrue(str_contains($html, 'Which colour?') && substr_count($html, 'type="radio"') === 3);
    }

    public function test_the_widget_needs_the_component(): void
    {
        $this->poll();
        config(['nina.components.poll' => false]);

        $this->assertFalse(Widget::poll('colour'));
    }

    public function test_an_inactive_poll_shows_nothing(): void
    {
        $this->poll(['active' => false]);

        $this->assertFalse(Widget::poll('colour'));
    }

    public function test_a_closed_poll_shows_its_results(): void
    {
        $this->poll(['closes_at' => now()->subDay()]);

        $this->assertStringContainsString('This poll has closed.', Widget::poll('colour'));
    }

    public function test_someone_who_has_voted_sees_the_results(): void
    {
        $poll = $this->poll();
        $poll->votes()->create(['poll_option_id' => $this->option($poll, 'Red'), 'voter' => Poll::voterKey('cookie-1')]);
        $this->app['request']->cookies->set(PollWidget::COOKIE, 'cookie-1');

        $this->assertStringNotContainsString('type="radio"', Widget::poll('colour'));
    }

    // Voting

    public function test_a_vote_is_counted_and_the_results_come_back(): void
    {
        $poll = $this->poll();

        $this->vote($poll, 'Green')->assertOk()->assertSee('Thank you for voting.')->assertSee('100%')->assertCookie(PollWidget::COOKIE);
        $this->assertSame([0, 1, 0], $poll->results()->pluck('votes')->all());
    }

    public function test_the_results_have_each_share(): void
    {
        $poll = $this->poll();
        $this->vote($poll, 'Red', 'a');
        $this->vote($poll, 'Red', 'b');
        $this->vote($poll, 'Blue', 'c');

        $this->assertSame([67, 0, 33], $poll->results()->pluck('percent')->all());
    }

    public function test_the_same_browser_votes_once(): void
    {
        $poll = $this->poll();
        $this->vote($poll, 'Red', 'cookie-1')->assertOk();

        $this->vote($poll, 'Blue', 'cookie-1')->assertSessionHasErrors(['option' => 'You have already voted in this poll.']);
        $this->assertSame(1, $poll->votes()->count());
    }

    public function test_the_cookie_is_not_stored(): void
    {
        $poll = $this->poll();

        $this->vote($poll, 'Red', 'cookie-1');

        $this->assertSame(Poll::voterKey('cookie-1'), $poll->votes()->sole()->voter);
    }

    public function test_an_answer_from_another_poll_is_refused(): void
    {
        $poll = $this->poll();
        $other = $this->poll(['reference' => 'other']);

        $this->postJson('/widget/poll/'.$poll->id, ['option' => $this->option($other, 'Red')])->assertUnprocessable()->assertJsonValidationErrors(['option' => 'Choose one of the answers.']);
    }

    public function test_a_closed_poll_takes_no_votes(): void
    {
        $poll = $this->poll(['closes_at' => now()->subMinute()]);

        $this->postJson('/widget/poll/'.$poll->id, ['option' => $this->option($poll, 'Red')])->assertUnprocessable()->assertJsonValidationErrors(['option' => 'This poll has closed.']);
    }

    public function test_hidden_results_are_not_sent_back(): void
    {
        $poll = $this->poll(['show_results' => false]);

        $this->vote($poll, 'Red')->assertOk()->assertSee('Thank you for voting.')->assertDontSee('100%');
    }

    public function test_without_javascript_the_page_comes_back(): void
    {
        $poll = $this->poll();

        $this->from('/somewhere')->post('/widget/poll/'.$poll->id, ['option' => $this->option($poll, 'Red')])->assertRedirect('/somewhere')->assertCookie(PollWidget::COOKIE);
    }

    // Answers

    public function test_changing_the_answers_keeps_the_votes_of_those_left(): void
    {
        $poll = $this->poll();
        $this->vote($poll, 'Red', 'a');
        $this->vote($poll, 'Blue', 'b');

        $poll->syncOptions("Blue\nYellow\nRed");

        $this->assertSame([['Blue', 1], ['Yellow', 0], ['Red', 1]], $poll->results()->map(fn ($result) => [$result['option']->name, $result['votes']])->all());
    }

    public function test_removing_an_answer_removes_its_votes(): void
    {
        $poll = $this->poll();
        $this->vote($poll, 'Red', 'a');

        $poll->syncOptions("Green\nBlue");

        $this->assertSame(0, $poll->votes()->count());
    }

    // The admin area

    public function test_a_poll_is_made_with_its_answers(): void
    {
        $this->actingAs($this->user(['level' => 4]))
            ->post('/admin/poll', ['name' => 'Colour', 'reference' => 'colour', 'question' => 'Which colour?', 'option_lines' => "Red\n\nGreen\n", 'show_results' => true, 'active' => true], self::INERTIA)
            ->assertRedirect()->assertSessionHasNoErrors();

        $this->assertSame(['Red', 'Green'], Poll::sole()->options->pluck('name')->all());
    }

    public function test_a_poll_needs_two_different_answers(): void
    {
        $this->actingAs($this->user(['level' => 4]))
            ->post('/admin/poll', ['name' => 'Colour', 'reference' => 'colour', 'question' => 'Which colour?', 'option_lines' => "Red\nRed"], self::INERTIA)
            ->assertSessionHasErrors('option_lines');
    }

    public function test_editing_a_poll_changes_its_answers(): void
    {
        $poll = $this->poll();

        $this->actingAs($this->user(['level' => 4]))
            ->put('/admin/poll/'.$poll->id, ['name' => 'Colour', 'reference' => 'colour', 'question' => 'Which colour now?', 'option_lines' => "Red\nPurple", 'active' => true], self::INERTIA)
            ->assertSessionHasNoErrors();

        $this->assertSame(['Which colour now?', ['Red', 'Purple']], [$poll->fresh()->question, $poll->fresh()->options->pluck('name')->all()]);
    }

    public function test_the_admin_form_shows_the_results(): void
    {
        $poll = $this->poll();
        $this->vote($poll, 'Green');

        $this->actingAs($this->user(['level' => 4]))->assertPanelSees("/admin/poll/$poll->id/edit", ['Green: 1 (100%)', 'Red\nGreen\nBlue']);
    }

    public function test_the_admin_table_counts_votes(): void
    {
        $poll = $this->poll();
        $this->vote($poll, 'Green');

        $this->assertSame(1, $this->actingAs($this->user(['level' => 4]))->panel('/admin/poll')['records']['data'][0]['cells']['votes_count']);
    }

    // Found in review

    public function test_a_refused_vote_from_the_script_gets_its_reason_not_a_page(): void
    {
        $poll = $this->poll();
        $this->vote($poll, 'Red', 'cookie-1');

        $this->withCookie(PollWidget::COOKIE, 'cookie-1')
            ->post('/widget/poll/'.$poll->id, ['option' => $this->option($poll, 'Blue')], ['X-Requested-With' => 'XMLHttpRequest', 'Accept' => 'application/json'])
            ->assertUnprocessable()->assertJsonValidationErrors(['option' => 'You have already voted in this poll.']);
    }

    public function test_two_polls_cannot_share_a_reference(): void
    {
        $this->poll();

        $this->actingAs($this->user(['level' => 4]))
            ->post('/admin/poll', ['name' => 'Again', 'reference' => 'colour', 'question' => 'Which?', 'option_lines' => "A\nB"], self::INERTIA)
            ->assertSessionHasErrors('reference');
    }
}
