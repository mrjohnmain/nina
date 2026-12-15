<?php

namespace MrJohnMain\Nina\Models;

/**
 * A one-question poll
 *
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Poll extends Base
{
    use \MrJohnMain\Nina\Traits\Active;
    use \MrJohnMain\Nina\Traits\Ownable;
    use \MrJohnMain\Nina\Traits\Orderable;
    use \MrJohnMain\Nina\Traits\Referenceable;
    use \Illuminate\Database\Eloquent\SoftDeletes;

    protected $casts = ['show_results' => 'boolean', 'active' => 'boolean', 'closes_at' => 'datetime'];

    public function options() {
        return $this->hasMany(PollOption::class)->orderBy('sequence')->orderBy('id');
    }

    public function votes() {
        return $this->hasMany(PollVote::class);
    }

    public function getIsOpenAttribute() {
        return $this->active && (!$this->closes_at || $this->closes_at->isFuture());
    }

    /**
     * Each option with its votes and share of them, as a whole percentage
     * @return \Illuminate\Support\Collection
     */
    public function results() {
        $options = $this->options()->withCount('votes')->get();
        $total = $options->sum('votes_count');

        return $options->map(fn($option) => [
            'option' => $option,
            'votes' => $option->votes_count,
            'percent' => $total ? (int) round($option->votes_count / $total * 100) : 0,
        ]);
    }

    /**
     * The options as one per line, as the admin area edits them
     * @return string
     */
    public function getOptionLinesAttribute() {
        return $this->options->pluck('name')->implode("\n");
    }

    /**
     * Make the options match one per line, keeping those whose words are the same, and their votes
     * @param string $lines Lines
     * @return void
     */
    public function syncOptions($lines) {
        $names = collect(preg_split('/\R/', (string) $lines))->map(fn($line) => trim($line))->filter()->unique()->values();
        $existing = $this->options()->get()->keyBy('name');

        // Eloquent's own except() goes by primary key, so the answers no longer listed are found by name
        foreach($existing->reject(fn($option) => $names->contains($option->name)) as $removed) {
            $removed->votes()->delete();
            $removed->delete();
        }

        foreach($names as $index => $name) {
            $existing->get($name, new PollOption(['poll_id' => $this->id, 'name' => $name]))->fill(['sequence' => $index + 1])->save();
        }

        $this->unsetRelation('options');
    }

    /**
     * The voter key stored for a browser's cookie, which cannot be turned back into it
     * @param string $cookie The voter cookie
     * @return string
     */
    public static function voterKey($cookie) {
        return hash_hmac('sha256', (string) $cookie, config('app.key'));
    }

    public function hasVoted($cookie) {
        return $cookie && $this->votes()->where('voter', self::voterKey($cookie))->exists();
    }
}
