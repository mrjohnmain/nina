<?php

namespace MrJohnMain\Nina\Library;

use MrJohnMain\Nina\Models\LogCommand;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Git
{
    /*
     * Get branches
     * @return \Collection
     */
    public static function branches() {
        if(self::command('git branch', $response)) {
            return $response;
        }

        return false;
    }

    /*
     * Get tags
     * @return \Collection
     */
    public static function tags() {
        if(self::command('git tag', $response)) {
            return $response;
        }

        return false;
    }

    /*
     * Create tag
     * @param string $identifier Identifier
     * @return boolean
     */
    public static function tag($identifier) {
        if(self::command('git tag ' . $identifier, $response)) {
            return self::push($identifier);
        }

        return false;
    }

    /*
     * Get current tag
     * @return string|false
     */
    public static function current() {
        $cmd = 'git describe --exact-match --tags 2>&1 || git rev-parse --short HEAD';

        if(self::command($cmd, $response)) {
            return $response[0];
        }

        return false;
    }

    /*
     * Push to branch
     * @param string $identifier Identifier
     * @return boolean
     */
    public static function commit($message) {
        if(self::command('git add app config public resources composer.lock package-lock.json .gitignore')) {
            return self::command('git commit -m ' . $message, $response);
        }
    }

    /*
     * Push to branch
     * @param string $identifier Identifier
     * @return boolean
     */
    public static function push($identifier) {
        return self::command('git push origin ' . $identifier, $response);
    }

    /*
     * Push to branch
     * @param string $identifier Identifier
     * @return boolean
     */
    public static function pushModule($identifier) {
        return self::command('git push origin ' . $identifier, $response);
    }

    /*
     * Pull from branch
     * @param string $identifier Identifier
     * @return boolean
     */
    public static function pull($identifier) {
        return self::command('git pull origin ' . $identifier, $response);
    }

    /*
     * Checkout branch or tag
     * @param string $identifier Identifier
     * @return boolean
     */
    public static function checkout($identifier) {
        return self::command('git checkout ' . $identifier, $response);
    }

    /*
     * Remote Update
     * @return boolean
     */
    public static function remoteUpdate() {
        return self::command('git remote update', $response);
    }

    /*
     * Release
     * @param string $identifier Identifier
     * @return boolean
     */
    public static function update(string $identifier) {

        if(self::checkout($identifier)) {
            self::command('npm i -y');
            self::command('composer install -y');
            self::command('php artisan migrate -y');

            return true;
        }

        return false;
    }

    /*
     * Execute command
     * @param string $command Command
     * @param \Collection [&$response=null] Response
     * @return boolean
     */
    protected static function command(string $command, &$response = null) {
        $full_command = 'cd ' . base_path() . ' && ' . $command;

        $response = null;
        $code = null;
        $success = false;
        try {
            ob_start();
            system($full_command, $code);
            $raw_response = trim(ob_get_contents());
            ob_end_clean();

            $response = \Str::of($raw_response)->split('/[\r\n]/')->filter();
            $success = true;
        }
        catch(\Throwable $e) {
        }

        LogCommand::log($command, $raw_response, $code, $success);

        return $success;
    }
}
