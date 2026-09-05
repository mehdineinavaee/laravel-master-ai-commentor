<?php

namespace App\Helper;

use App\Models\Country;

class ShortMessageService
{
    private $apiKey;
    private $patternId;
    private $toNumber;
    private $value;

    public function __construct($patternId = null, $user = null, $value = null)
    {
        $this->apiKey = env("SMS_API_KEY");
        $this->patternId = $patternId;
        $this->value = $value;

        if ($user) {
            // گرفتن شماره کامل از user + country
            $country = Country::find($user->country_id);
            if ($country) {
                $this->toNumber = '+' . $country->iso_code . $user->username;
            }
        }
    }

    public function sendMessage()
    {
        $baseUrl = "https://edge.ippanel.com/v1";

        $postData = json_encode([
            "sending_type" => "pattern",
            // انواع می تواند pattern یا webservice باشد که نحوه استفاده آن ها متفاوت است:
            // اگر از pattern استفاده می کنید:
            // https://docs.ippanel.com/docs/send/pattern/
            // اگر از webservice استفاده می کنید:
            // https://docs.ippanel.com/docs/send/webservice
            "from_number" => env("SENDER"),
            "code" => $this->patternId,
            "recipients" => [$this->toNumber],
            "params" => [
                "verification-code" => $this->value,
            ]
        ]);

        $curl = curl_init();

        curl_setopt_array($curl, [
            CURLOPT_URL => $baseUrl . "/api/send",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                "Content-Type: application/json",
                "Authorization: " . $this->apiKey
            ],
            CURLOPT_POSTFIELDS => $postData,
        ]);

        $response = curl_exec($curl);

        curl_close($curl);

        return $response;
    }
}
