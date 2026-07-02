<?php

namespace App\Core\v1\PsuQRCodePayment\src\Factory;

use App\Core\v1\PsuQRCodePayment\Contracts\IBilling;
use App\Core\v1\PsuQRCodePayment\src\CreateBilling;
use App\Core\v5\Lib\Process\Plugins\Factory\BaseFactory;
use App\Core\v5\Lib\Process\Plugins\Util\FactoryProcess;
use Illuminate\Database\Eloquent\Model;

class PerformMasQrCodeFactory extends BaseFactory
{

    protected function factories(): FactoryProcess
    {
        return new FactoryProcess(
            fn(IBilling $massable) => $massable,
            fn(IBilling $massable) => [
                new CreateBilling(new ClientFactory),
                new UrmoQrCodeFactory,
            ]
        );
    }
}
