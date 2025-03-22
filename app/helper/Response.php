<?php
class Response
{
    // Gửi response thành công
    public function sendSuccess($data = null, $statusCode = 200)
    {
        header('Content-Type: application/json');
        http_response_code($statusCode);
        
        echo json_encode([
            'status' => 'success',
            'data' => $data
        ]);
        
        exit;
    }
    
    // Gửi response lỗi
    public function sendError($message, $statusCode = 400)
    {
        header('Content-Type: application/json');
        http_response_code($statusCode);
        
        echo json_encode([
            'status' => 'error',
            'message' => $message
        ]);
        
        exit;
    }
}