<?php

namespace App\Enums;

enum TransactionType:string
{
    case Deposit = 'deposit';
    case Withdraw = 'withdraw';
    case Transfer = 'transfer';
    case TransferIn = 'transfer_in';
    case TransferOut = 'transfer_out';
}
