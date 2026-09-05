<?php

namespace App\Helper;

use nusoap_client;

class MellatPayment
{
  private $terminalId;
  private $username;
  private $password;
  private $amount;
  private $orderId;
  private $additionalData;
  private $callBackUrl;

  public function __construct(
    $terminalId,
    $username,
    $password,
    $amount = '',
    $orderId = '',
    $additionalData = '',
    $callBackUrl = ''
  ) {
    $this->terminalId = $terminalId;
    $this->username = $username;
    $this->password = $password;
    $this->amount = $amount;
    $this->orderId = $orderId;
    $this->additionalData = $additionalData;
    $this->callBackUrl = $callBackUrl;
  }

  public function payment()
  {
    include_once(__DIR__ . '/nusoap.php');

    $parameters = array(
      'terminalId' => $this->terminalId,
      'userName' => $this->username,
      'userPassword' => $this->password,
      'orderId' => $this->orderId,
      'amount' => $this->amount,
      'localDate' => date('Ymd'),
      'localTime' => date('Gis'),
      'additionalData' => $this->additionalData,
      'callBackUrl' => $this->callBackUrl,
      'payerId' => '0'
    );

    $client = new nusoap_client('https://bpm.shaparak.ir/pgwchannel/services/pgw?wsdl');
    $namespace = 'http://interfaces.core.sw.bps.com/';
    $result = $client->call('bpPayRequest', $parameters, $namespace);
    if ($client->fault) {
      return [
        "type" => "danger",
        "message" => 'اتصال به درگاه بانکی دارای اشکال است لطفاً دوباره تلاش نمایید',
      ];
    } else {
      $err = $client->getError();
      if ($err) {
        return [
          "type" => "danger",
          "message" => 'تراکنش با خطا مواجه شد ' . $err,
        ];
      } else {
        $res = explode(',', $result);
        $ResCode = $res[0];
        if ($ResCode == "0") {
          return [
            "type" => "success",
            "res" => $res[1],
          ];
        } else {
          return [
            "type" => "danger",
            "message" => $this->CheckStatus($result),
          ];
        }
      }
    }
  }

  public function verify()
  {
    if ($_POST['ResCode'] == '0') {
      include_once(__DIR__ . '/nusoap.php');
      $client = new nusoap_client('https://bpm.shaparak.ir/pgwchannel/services/pgw?wsdl');
      $namespace = 'http://interfaces.core.sw.bps.com/';

      $terminalId = $this->terminalId;
      $userName = $this->username;
      $userPassword = $this->password;
      $orderId = $_POST['SaleOrderId'];

      $verifySaleOrderId = $_POST['SaleOrderId'];
      $verifySaleReferenceId = $_POST['SaleReferenceId'];

      $parameters = array(
        'terminalId' => $terminalId,
        'userName' => $userName,
        'userPassword' => $userPassword,
        'orderId' => $orderId,
        'saleOrderId' => $verifySaleOrderId,
        'saleReferenceId' => $verifySaleReferenceId
      );

      $result = $client->call('bpVerifyRequest', $parameters, $namespace);
      if ($result == '0') {
        $result = $client->call('bpSettleRequest', $parameters, $namespace);
        if ($result == '0') {
          return [
            "type" => "success",
            "payment_receipt" => $verifySaleReferenceId,
            "order_id" => $orderId
          ];
        } else {
          $client->call('bpReversalRequest', $parameters, $namespace);
          return [
            "type" => "danger",
            "message" => $this->CheckStatus($result)
          ];
        }
      } else {
        $client->call('bpReversalRequest', $parameters, $namespace);
        return [
          "type" => "danger",
          "message" => $this->CheckStatus($result)
        ];
      }
    } else {
      return [
        "type" => "danger",
        "message" => $this->CheckStatus($_POST['ResCode'])
      ];
    }
  }

  public function CheckStatus($ecode)
  {
    $trMsg = "";
    switch ($ecode) {
      case 0:
        $trMsg = "تراکنش با موفقيت انجام شد";
        break;
      case 11:
        $trMsg = "شماره کارت نامعتبر است";
        break;
      case 12:
        $trMsg = "موجودي کافي نيست";
        break;
      case 13:
        $trMsg = "رمز نادرست است";
        break;
      case 14:
        $trMsg = "تعداد دفعات وارد کردن رمز بیش از حد مجاز است";
        break;
      case 15:
        $trMsg = "کارت نامعتبر است";
        break;
      case 16:
        $trMsg = "دفعات برداشت وجه بيش از حد مجاز است";
        break;
      case 17:
        $trMsg = "کاربر از انجام تراکنش منصرف شده است";
        break;
      case 18:
        $trMsg = "تاريخ انقضاي کارت گذشته است";
        break;
      case 19:
        $trMsg = "مبلغ برداشت وجه بيش از حد مجاز است";
        break;
      case 21:
        $trMsg = "پذيرنده نامعتبر است";
        break;
      case 23:
        $trMsg = "خطاي امنيتي رخ داده است";
        break;
      case 24:
        $trMsg = "اطلاعات کاربري پذيرنده نامعتبر است";
        break;
      case 25:
        $trMsg = "مبلغ نامعتبر است";
        break;
      case 31:
        $trMsg = "پاسخ نامعتبر است";
        break;
      case 32:
        $trMsg = "فرمت اطلاعات وارد شده صحيح نمی باشد";
        break;
      case 33:
        $trMsg = "حساب نامعتبر است";
        break;
      case 34:
        $trMsg = "خطاي سيستمي";
        break;
      case 35:
        $trMsg = "تاريخ نامعتبر است";
        break;
      case 41:
        $trMsg = "شماره درخواست تکراري است";
        break;
      case 42:
        $trMsg = "تراکنش Sale يافت نشد";
        break;
      case 43:
        $trMsg = "قبلاً درخواست Verify داده شده است";
        break;
      case 44:
        $trMsg = "درخواست Verify يافت نشد";
        break;
      case 45:
        $trMsg = "تراکنش Settle شده است";
        break;
      case 46:
        $trMsg = "تراکنش Settle نشده است";
        break;
      case 47:
        $trMsg = "تراکنش Settle يافت نشد";
        break;
      case 48:
        $trMsg = "تراکنش Reverse شده است";
        break;
      case 49:
        $trMsg = "تراکنش Refund يافت نشد";
        break;
      case 51:
        $trMsg = "تراکنش تکراري است";
        break;
      case 54:
        $trMsg = "تراکنش مرجع موجود نيست";
        break;
      case 55:
        $trMsg = "تراکنش نامعتبر است";
        break;
      case 61:
        $trMsg = "خطا در واريز";
        break;
      case 111:
        $trMsg = "صادر کننده کارت نامعتبر است";
        break;
      case 112:
        $trMsg = "خطاي سوييچ صادر کننده کارت";
        break;
      case 113:
        $trMsg = "پاسخي از صادر کننده کارت دريافت نشد";
        break;
      case 114:
        $trMsg = "دارنده کارت مجاز به انجام اين تراکنش نیست";
        break;
      case 412:
        $trMsg = "شناسه قبض نادرست است";
        break;
      case 413:
        $trMsg = "شناسه پرداخت نادرست است";
        break;
      case 414:
        $trMsg = "سازمان صادر کننده قبض نامعتبر است";
        break;
      case 415:
        $trMsg = "زمان جلسه کاري به پايان رسيده است";
        break;
      case 416:
        $trMsg = "خطا در ثبت اطلاعات";
        break;
      case 417:
        $trMsg = "شناسه پرداخت کننده نامعتبر است";
        break;
      case 418:
        $trMsg = "اشکال در تعريف اطلاعات مشتري";
        break;
      case 419:
        $trMsg = "تعداد دفعات ورود اطلاعات از حد مجاز گذشته است";
        break;
      case 421:
        $trMsg = "IP نامعتبر است";
        break;
    }

    return $trMsg;
  }
}
