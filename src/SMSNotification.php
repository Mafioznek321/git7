<?php

namespace Mafioznek\Git7;

class SMSNotification extends AbstractNotification
{
    public function send(string $message): string
    {
        $this->status = 'Сообщение отправлено';
        $this->timestamp = date('Y-m-d H:i:s');
        return "SMS отправлен с таким содержимым: {$message}";
    }

    public function getType(): string
    {
        return 'SMS';
    }
}