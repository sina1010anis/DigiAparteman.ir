<?php

namespace App\Repo\Messages;

use App\Models\World;
use App\Repo\World\GetDataWorld;

class BaleBotClass implements MessageClassInterface  {

    private $url;

    private $status = true;

    public function __construct(public array $mobiles, public $world)
    {

        if (isset($world, $world->token, $world->id_bot)) {

            $token = $world->token;

            return $this->url = "https://tapi.bale.ai/bot{$token}/sendMessage";

        }

        return $this->status = false;

    }

    public function sendMessage($text) {


        if ($this->status) {

            foreach($this->mobiles as $mobile){

                $postData = [

                    'chat_id' =>  $this->world->id_bot,

                    'text' => env('APP_PANEL_NAME').' ('.$this->world->name.') '." از طرف یا برای ( $mobile ) ".': '. $text

                ];

                $this->sendSingel($postData);

            }

        }

    }



    public function sendSingel(string|array $data) // Send Message Base
    {


        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, $this->url);

        curl_setopt($ch, CURLOPT_POST, true);

        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));

        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        curl_exec($ch);

        return curl_close($ch);


    }

    public function startPolling()  // Test Connection For Channel Bale
    {

        $world = World::find($this->world->id);

        $world->update(['id_bot' => '482758404']);

        $this->sendMessage('تبریک ربات شما با موفقیت به نرم افزار دیجیتال آپارتمان شما متصل شد...');

    }
}
