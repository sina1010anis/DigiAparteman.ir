<?php

namespace App\Repo\Messages;

use App\Models\World;
use App\Repo\World\GetDataWorld;
use Illuminate\Container\Attributes\Log;
use Illuminate\Support\Facades\Log as FacadesLog;

class BaleMyClass implements MessageClassInterface  {

    private $url;

    private $status = true;

    public function __construct()
    {

        $token = '2132034705:QJGuxBeNvikQBuaLXWQNOhxJdqJqMnO2dELLBm6u';

        return $this->url = "https://tapi.bale.ai/bot{$token}/sendMessage";

    }

    public function sendMessage($text)
    {

        $postData = [

            'chat_id' =>  '482758404',

            'text' => $text

        ];

        FacadesLog::info($postData);

        $this->sendSingel($postData);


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
