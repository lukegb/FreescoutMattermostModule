<?php

namespace Modules\Mattermost\Entities;

use Illuminate\Database\Eloquent\Model;

class MattermostSettings extends Model
{
    protected $table = 'mattermost';

    public $timestamps = false;

    protected $primaryKey = 'mailbox_id';

    public $incrementing = false;

    protected $fillable = ['mailbox_id', 'enabled', 'webhook_url', 'channel', 'include_body'];

    protected function elideBody($text) {
        $length = 200;
        if (strlen($text) < $length) {
            return $text;
        } else {
            return substr($text, 0, $length) . "...";
        }
    }

    public function sendNewConversationEvent($conversation, $thread, $customer) {
        if (!$this->enabled || !$this->webhook_url) {
            return;
        }

        $home = \Helper::urlHome();
        $conversation_url = $home . "/conversation/" . $conversation->id;

        $this->sendEmbed([
            "pretext" => "New FreeScout conversation: _" . $conversation->subject . "_ (from _" . $customer->getFullName() . "_)",
            "author_name" => $customer->getFullName(),
            "author_link" => $customer->urlView(),
            "author_icon" => $customer->getPhotoUrl(),
            "title" => $conversation->subject,
            "title_link" => $conversation_url,
            "text" => $this->include_body ? $this->elideBody($thread->getBodyAsText()) : "",
        ]);
    }

    public function sendNewReplyEvent($conversation, $thread, $customer) {
        if (!$this->enabled || !$this->webhook_url) {
            return;
        }

        $home = \Helper::urlHome();
        $conversation_url = $home . "/conversation/" . $conversation->id;

        $this->sendEmbed($settings->webhook_url, $settings->channel, [
            "pretext" => "New FreeScout reply: _" . $conversation->subject . "_ (from _" . $customer->getFullName() . "_)",
            "author_name" => $customer->getFullName(),
            "author_link" => $customer->urlView(),
            "author_icon" => $customer->getPhotoUrl(),
            "title" => $conversation->subject,
            "title_link" => $conversation_url,
            "text" => $this->include_body ? $this->elideBody($thread->getBodyAsText()) : "",
        ]);
    }

    protected function sendEmbed($attachment) {
        $payload = [
            'attachments' => [$attachment],
        ];
        if ($this->channel !== "") {
            $payload['channel'] = $this->channel;
        }

        $client = new \GuzzleHttp\Client([
            'timeout' => config('app.curl_timeout'),
            'proxy'   => config('app.proxy'),
        ]);
        $client->request('POST', $this->webhook_url, [
            'json' => $payload,
        ]);
    }
}
