<?php

// Subject Interface
interface BankAccount {
    public function withdraw($amount);
    public function getBalance();
}

// Real Subject
class RealBankAccount implements BankAccount {
    private $balance;

    public function __construct($initialBalance) {
        $this->balance = $initialBalance;
    }

    public function withdraw($amount) {
        if ($amount > $this->balance) {
            echo "Insufficient funds!\n";
            return;
        }
        $this->balance -= $amount;
        echo "Withdrew $amount. Remaining balance: {$this->balance}\n";
    }

    public function getBalance() {
        return $this->balance;
    }
}

// Proxy
class BankAccountProxy implements BankAccount {
    private $realAccount;
    private $isAuthenticated;

    public function __construct($initialBalance, $isAuthenticated) {
        $this->realAccount = new RealBankAccount($initialBalance);
        $this->isAuthenticated = $isAuthenticated;
    }

    public function withdraw($amount) {
        if (!$this->isAuthenticated) {
            echo "Access denied: Authentication required!\n";
            return;
        }
        $this->realAccount->withdraw($amount);
    }

    public function getBalance() {
        if (!$this->isAuthenticated) {
            echo "Access denied: Authentication required!\n";
            return null;
        }
        return $this->realAccount->getBalance();
    }
}

// Client Code
$proxy = new BankAccountProxy(1000, true); // Authenticated
$proxy->withdraw(200);
echo "Balance: " . $proxy->getBalance() . "\n";

$unauthenticatedProxy = new BankAccountProxy(1000, false); // Not authenticated
$unauthenticatedProxy->withdraw(200);
echo "Balance: " . $unauthenticatedProxy->getBalance() . "\n";

?>
