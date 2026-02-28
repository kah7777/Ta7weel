<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Money\Currencies\ISOCurrencies;
use Money\Currency;
use Money\Money;
use Money\Formatter\DecimalMoneyFormatter;


class CurrencyController extends Controller
{
    public function index()
    {
        $base =
            $currencies = Http::get('https://cdn.jsdelivr.net/npm/@fawazahmed0/currency-api@latest/v1/currencies.json');
        return response($currencies);
    }

    public function getCurrency($base)
    {
        $currency = Http::get('https://cdn.jsdelivr.net/npm/@fawazahmed0/currency-api@latest/v1/currencies/' . $base . '.json');
        return response($currency);
    }

    public function getCurrencyWithTime($base, $date)
    {
        if ($date != null) {
            $currency = Http::get('https://cdn.jsdelivr.net/npm/@fawazahmed0/currency-api@' . $date . '/v1/currencies/' . $base . '.json');
            return response($currency);
        } else {
            $currency = Http::get('https://cdn.jsdelivr.net/npm/@fawazahmed0/currency-api@latest/v1/currencies/' . $base . '.json');
            return response($currency);
        }
    }

    public function TransferToCurrency($baseCurrency, $targetCurrency, $amount)
    {
        if ($amount != 0) {

            $baseRate = Http::get('https://cdn.jsdelivr.net/npm/@fawazahmed0/currency-api@latest/v1/currencies/' . $baseCurrency . '.json'); //getting the target rate from api
            $targetRate = data_get($baseRate, '' . $baseCurrency . '.' . $targetCurrency); //getting the target rate from api
            $targetRate = $targetRate * 100;

            $targetMoney = new Money($targetRate, new Currency($targetCurrency));
            $resultMoney = $targetMoney->multiply($amount);

            $formatter = new DecimalMoneyFormatter(
                new ISOCurrencies()
            );

            $formatted = $formatter->format($resultMoney);

            return response()->json([
                'message' => $formatted
            ]);
        } else {
            return response()->json([
                'message' => 'The amount should be greater than zero',
            ]);
        }
    }
}
