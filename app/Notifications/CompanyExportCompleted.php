<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\DatabaseMessage;

class CompanyExportCompleted extends Notification
{
    public $fileName;
    public $rows;
    public $url;

    public function __construct($fileName, $rows, $url = null)
    {
        $this->fileName = $fileName;
        $this->rows = $rows;
        $this->url = $url;
    }

    public function via($notifiable)
    {
        return ['database']; // Could add 'mail'
    }

    public function toDatabase($notifiable)
    {
        return [
            'title' => 'گزارش خروجی شرکت‌ها آماده شد',
            'body' => "{$this->rows} رکورد با موفقیت خروجی گرفته شد.",
            'url' => $this->url, // e.g. download link
            'file_name' => $this->fileName,
        ];
    }
}
