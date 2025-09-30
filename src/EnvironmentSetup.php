<?php

namespace Criarenet\BBBoleto;



class EnvironmentSetup {

    public function setup($appKey)
    {
        $setDotEnv = env("ENVIROMENT");
        if($setDotEnv == "SANDBOX") {
            return Environment::sandbox($appKey);
        }
        if ($setDotEnv == "PRODUCTION") {
            return Environment::production($appKey);
        }
    }
}