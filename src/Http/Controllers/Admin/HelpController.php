<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

use Illuminate\Http\Request;

class HelpController extends ResourceController
{
    use \MrJohnMain\Nina\Traits\Controller\ShowsDetails;

    protected const SEARCHED = ['name', 'content'];

    protected $title = 'Help Ticket';

    protected $default_sort_column = 'created_at';
    protected $default_sort_direction = 'desc';

    protected function query() {
        return parent::query()->with('user')->withCount('comments');
    }

    protected function filters() {
        return [
            'open' => ['Open', fn($query) => $query->open()],
            'closed' => ['Closed', fn($query) => $query->closed()],
        ];
    }

    protected function columns() {
        return [
            ['key' => 'name', 'label' => 'Ticket'],
            ['key' => 'user', 'label' => 'From', 'sortable' => false, 'value' => fn($help) => $help->user?->name],
            ['key' => 'created_at', 'label' => 'Sent', 'type' => 'datetime'],
            ['key' => 'comments_count', 'label' => 'Replies', 'type' => 'number', 'order' => 'comments_count'],
            ['key' => 'status', 'label' => 'Status', 'type' => 'badge', 'sortable' => false, 'value' => fn($help) => $this->status($help)],
        ];
    }

    protected function status($help) {
        return [$help->status, $help->open ? 'info' : 'neutral'];
    }

    protected function canEdit($help) {
        return false;
    }

    protected function canDelete($help) {
        return (bool) $help->authorised;
    }

    protected function rowUrl($help) {
        return $this->to('show', $help);
    }

    /**
     * Show the ticket
     *
     * @return \Inertia\Response
     */
    public function show(Request $request, $id)
    {
        $help = $this->findRecord($id);

        return $this->details($help->name, [
            'back' => ['Help tickets', $this->to('index')],
            'badge' => $this->status($help),
            'actions' => [$help->open
                ? $this->action('Close ticket', 'check', route('admin.help.close', $help->id), ['confirm' => 'Close this ticket? Whoever sent it will be emailed.'])
                : $this->action('Reopen ticket', 'rotate-left', route('admin.help.reopen', $help->id), ['confirm' => 'Reopen this ticket? Whoever sent it will be emailed.'])],
            'delete' => $this->deleteUrl($help),
            'blocks' => [
                ['type' => 'thread', 'title' => 'Conversation', 'entries' => collect([$this->entry($help, 'help', [$help->id])])->concat($help->comments()->with('user')->get()->map(fn($comment) => $this->entry($comment, 'help.comment', [$help->id, $comment->id])))],
                $help->open ? $this->formBlock('Reply', route('admin.help.comment.store', $help->id), [
                    $this->field('content', 'Message', 'textarea', '', ['required' => true, 'rows' => 6]),
                    $this->field('file', 'Attach a file', 'file', null),
                ], ['submit' => 'Send reply']) : $this->notice('This ticket is closed. Reopen it to reply.'),
                $this->detailList('From', ['Name' => $help->user?->name, 'Email' => $help->user ? [$help->user->email, 'mailto:' . $help->user->email] : null], true),
            ],
        ]);
    }

    protected function entry($message, $route, array $ids) {
        return [
            'who' => $message->user?->name ?? 'Someone who has left',
            'when' => $message->created_at?->toIso8601String(),
            'html' => $message->content_parsed,
            'file' => $message->hasFile() ? [$message->clean_filename, route('admin.' . $route . '.download', $ids)] : null,
            'delete' => $route === 'help.comment' && $message->isAuthorised() ? route('admin.help.comment.destroy', $ids) : null,
        ];
    }

    /**
     * Download associated file
     *
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function download(Request $request, $id)
    {
        $help = $this->findRecord($id);

        abort_unless($help->hasFile(), 404);

        return response()->download($help->path, $help->clean_filename);
    }

    /**
     * Close ticket
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function close(Request $request, $id)
    {
        $this->findRecord($id)->close();

        return redirect()->to($this->to('index'))->with('message', 'The help ticket has been closed');
    }

    /**
     * Reopen ticket
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function reopen(Request $request, $id)
    {
        $help = $this->findRecord($id);
        $help->reopen();

        return redirect()->to($this->to('show', $help))->with('message', 'The help ticket has been reopened');
    }
}
