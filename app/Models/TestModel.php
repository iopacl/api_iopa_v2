<?php

namespace App\Models;

class TestModel
{
    public function getMensaje(): array
    {
        return [
            'success' => true,
            'message' => 'Slim 4 funcionando correctamente',
            'timestamp' => date('Y-m-d H:i:s')
        ];
    }
}