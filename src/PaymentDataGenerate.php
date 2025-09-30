<?php

namespace Criarenet\BBBoleto;

use DateTime;

class PaymentDataGenerate
{


    public function getPaymentData($data)
    {

        if(strpos($data['valorOriginal'],".") === false) {
            $data['valorOriginal'] = strval($data['valorOriginal'])."00";
        } else {
            $data['valorOriginal'] = str_replace('.', '', $data['valorOriginal']);
        }
        $bank = "001";
        $coinCode = 9;
        $dueDateFactor = $this->dueDateFactor($data['dataVencimento']);
        $amont = str_pad($data['valorOriginal'], 10, '0', STR_PAD_LEFT);
        $zeros = "000000";
        $number = substr($data['numeroTituloCliente'], -17);
        $wallet = $data['numeroCarteira'] == null ? 17 : $data['numeroCarteira'];
        $barCodeDV = $this->barCodeDV($bank . $coinCode . $dueDateFactor . $amont . $zeros . $number . $wallet);
        $barCode = $bank . $coinCode . $barCodeDV . $dueDateFactor . $amont . $zeros . $number . $wallet;
        $digitableLine = $this->makeDigitableLine($barCode);

        return ['codigoBarras'=>$barCode,'linhaDigitavel'=>$digitableLine];

    }

    public function makeDigitableLine($barCode) {
    //  gerando campo 1 da linha digitável
    $p1 = substr($barCode, 0, 4);
    $p2 = substr($barCode, 19, 5);
    $p3 = $this->digitableLineFieldDV("$p1$p2");
    $p4 = "$p1$p2$p3";
    $p5 = substr($p4, 0, 5);
    $p6 = substr($p4, 5);
    $field1 = "$p5$p6";

    //  gerando campo 2 da linha digitável
    $p1 = substr($barCode, 24, 10);
    $p2 = $this->digitableLineFieldDV($p1);
    $p3 = "$p1$p2";
    $p4 = substr($p3, 0, 5);
    $p5 = substr($p3, 5);
    $field2 = "$p4$p5";

    //  gerando campo 3 da linha digitável

    $p1 = substr($barCode, 34, 10);
    $p2 = $this->digitableLineFieldDV($p1);
    $p3 = "$p1$p2";
    $p4 = substr($p3, 0, 5);
    $p5 = substr($p3, 5);
    $field3 = "$p4$p5";

    //  gerando campo 4 da linha digitável

    $field4 = substr($barCode, 4, 1);

    //  gerando campo 5 da linha digitável

    $field5 = substr($barCode, 5, 14);

    return "$field1$field2$field3$field4$field5";
    }


    public function dueDateFactor($dueDate)
    {

        $dueDate = date("Y-m-d", strtotime($dueDate));

        $today = date('Y-m-d');
        $newBase = "2025-02-22";

        if (strtotime($today) <= strtotime($today)) {
            $baseBase = "1997-10-07";
        } else {
            $baseBase = $newBase;
        }

        $base = new DateTime($baseBase);
        $due = new DateTime($dueDate);

        $diff = $base->diff($due);

        return $diff->days;

    }


    public function barCodeDV($barCodeNumber)
    {
        $sum = 0;
        $base = 9;
        $r = 0;
        $factor = 2;
        for ($i = strlen($barCodeNumber); $i > 0; $i--) {
            $number[$i] = substr($barCodeNumber, $i - 1, 1);
            $partial[$i] = $number[$i] * $factor;
            $sum += $partial[$i];
            if ($factor == $base) {
                $factor = 1;
            }
            $factor++;
        }
        $sum *= 10;
        $rest = $sum % 11;
        if ($rest == "0" or $rest == "X" or $rest > 9) {
            $rest = 1;
        }
        return $rest;
    }

    public function digitableLineFieldDV($field)
    {
        $totalNumber = 0;
        $factor = 2;

        for ($i = strlen($field); $i > 0; $i--) {
            $number[$i] = substr($field,$i-1,1);
            $partial[$i] = $number[$i] * $factor;
            $totalNumber .= $partial[$i];
            if ($factor == 2) {
                $factor = 1;
            }
            else {
                $factor = 2;
            }
        }

        $sum = 0;
        for ($i = strlen($totalNumber); $i > 0; $i--) {
            $numbers[$i] = substr($totalNumber,$i-1,1);
            $sum += $numbers[$i];
        }
        $rest = $sum % 10;
        $dv = 10 - $rest;
        if ($rest == 0) {
            $dv = 0;
        }

        return $dv;
    }


}