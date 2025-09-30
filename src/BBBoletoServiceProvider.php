<?php

namespace Criarenet\BBBoleto;

use Illuminate\Support\ServiceProvider;

class BBBoletoServiceProvider extends ServiceProvider {

    public function boot()
    {

    }

    public function register()
    {
        $this->app->bind('bbToken', function () {
            return new AuthenticationToken();
        });

        $this->app->bind('registryTitle', function () {
            return new TitleManager();
        });
        $this->app->bind('listTitle', function () {
            return new TitleManager();
        });
        $this->app->bind('queryTitle', function () {
            return new TitleManager();
        });
        $this->app->bind('amortizeTitle', function () {
            return new TitleManager();
        });
        $this->app->bind('updateTitle', function () {
            return new TitleManager();
        });

        $this->app->bind('getPaymentData', function () {
            return new PaymentDataGenerate();
        });

    }


}
