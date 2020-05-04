<?php

namespace MrJohnMain\Nina\Traits\Controller;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
trait JSON {

    /**
     * Send success
     * @param string [$message='OK'] Message
     * @param integer [$response_code=200] Response code
     */
    protected function sendSuccess($message = 'OK', $response_code = 200) {
        return $this->sendResponse([], $message, $response_code);
    }

    /**
     * Send failure
     * @param string [$message='Error'] Message
     * @param integer [$response_code=404] Response code
     */
    protected function sendFailure($message = 'Error', $response_code = 404) {
        return $this->sendResponse([], $message, $response_code);
    }

    /**
     * Send error
     * @param array $data Data
     * @param string [$message='OK'] Message
     * @param integer [$response_code=200] Response code
     * @return void
     */
    protected function sendResponse($data, $message = 'OK', $response_code = 200) {
        $data = ['success' => ($response_code >= 200 && $response_code < 300), 'message' => $message, 'data' => $data];

        return response()->json($data, $response_code);
    }
}