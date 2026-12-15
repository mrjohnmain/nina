<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Who has signed up to the newsletter. People join through Widget::newsletter(), so none are added here.
 */
class NewsletterSubscriberController extends ResourceController
{
    protected $title = 'Newsletter';

    protected $singular = 'Subscriber';

    protected const SEARCHED = ['email', 'list'];

    protected $default_sort_column = 'created_at';
    protected $default_sort_direction = 'desc';

    protected function columns() {
        return [
            ['key' => 'email', 'label' => 'Email'],
            ['key' => 'list', 'label' => 'List'],
            ['key' => 'status', 'label' => 'Status', 'type' => 'badge', 'sortable' => false, 'value' => fn($subscriber) => ['subscribed' => ['Subscribed', 'good'], 'pending' => ['Waiting to confirm', 'info'], 'unsubscribed' => ['Left', 'neutral']][$subscriber->status]],
            ['key' => 'confirmed_at', 'label' => 'Confirmed', 'type' => 'datetime'],
            ['key' => 'created_at', 'label' => 'Signed up', 'type' => 'datetime'],
        ];
    }

    protected function filters() {
        return [
            'subscribed' => ['Subscribed', fn($query) => $query->subscribed()],
            'pending' => ['Waiting to confirm', fn($query) => $query->whereNull('confirmed_at')->whereNull('unsubscribed_at')],
            'unsubscribed' => ['Left', fn($query) => $query->whereNotNull('unsubscribed_at')],
        ];
    }

    protected function actions($record = null) {
        return $record ? [] : [$this->action('Download subscribers', 'download', route('admin.newsletter-subscriber.export'), ['method' => 'get'])];
    }

    protected function nameOf($record) {
        return $record->email;
    }

    protected function canEdit($record) {
        return false;
    }

    protected function canDelete($record) {
        return request()->user()->isAdmin();
    }

    /**
     * Those subscribed, with the link each needs in what is sent to them, for a mailing service
     * @return StreamedResponse
     */
    public function export() {
        return response()->streamDownload(function() {
            $out = fopen('php://output', 'w');

            fputcsv($out, ['email', 'list', 'confirmed_at', 'unsubscribe_url']);

            \MrJohnMain\Nina\Models\NewsletterSubscriber::subscribed()->orderBy('list')->orderBy('email')->each(function($subscriber) use ($out) {
                fputcsv($out, array_map([self::class, 'csvCell'], [$subscriber->email, $subscriber->list, $subscriber->confirmed_at->toIso8601String(), $subscriber->unsubscribe_url]));
            });

            fclose($out);
        }, 'newsletter-subscribers-' . now()->format('Y-m-d') . '.csv', ['Content-Type' => 'text/csv']);
    }

    /**
     * A value that a spreadsheet will not run as a formula, as an address such as =1+2@example.com is allowed
     * @param string $value Value
     * @return string
     */
    public static function csvCell($value) {
        return preg_match('/^[=+\-@\t\r]/', (string) $value) ? "'" . $value : (string) $value;
    }
}
