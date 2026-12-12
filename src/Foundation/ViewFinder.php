<?php

namespace MrJohnMain\Nina\Foundation;

use Illuminate\View\FileViewFinder;

/**
 * Keeps a site's copies of NINA's views out of the admin area, which is the same on every site.
 * A site adds to it through nina.json instead.
 *
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class ViewFinder extends FileViewFinder
{
    private const NAMESPACE = 'nina::';

    private const VIEWS = __DIR__ . '/../../resources/views';

    /**
     * Get the fully-qualified location of the view.
     *
     * @param  string  $view
     * @return string
     */
    public function find($view)
    {
        $name = str_starts_with($view, self::NAMESPACE) ? substr($view, strlen(self::NAMESPACE)) : null;

        return $name && $this->isFixed($name) ? $this->findInPaths($name, [self::VIEWS]) : parent::find($view);
    }

    /**
     * Check if only NINA's own version of a view can be used
     * @param string $name Name, without its namespace
     * @return boolean
     */
    private function isFixed($name)
    {
        if(self::belongsToAdmin($name)) {
            return true;
        }

        // The admin area also uses parts of public pages. Emails it sends are for customers, so stay the site's
        return !str_starts_with($name, 'email.') && request()->route()?->named('admin.*');
    }

    /**
     * Check if a view is one of the admin area's
     * @param string $name Name, without its namespace
     * @return boolean
     */
    public static function belongsToAdmin($name)
    {
        return str_starts_with($name, 'admin.') || $name === 'layouts.admin';
    }
}
