<?php
// === Personal Banking System ===

class BankAccount {
    private $accountNumber;
    private $accountHolderName;
    private $balance;
    private $accountType;
    private $transactionHistory;
    public function __construct($accountNumber, $accountHolderName, $initialBalance, $accountType) {
        $this->accountNumber = $accountNumber;
        $this->accountHolderName = $accountHolderName;
        $this->balance = $initialBalance;
        $this->accountType = $accountType;
        $this->transactionHistory = [];
    }

    // Deposit function
    public function deposit($amount) {
        if ($amount <= 0) {
            $this->addTransaction("Deposit", $amount, false);
            return "Deposit failed: Invalid amount ($amount).";
        }
        $this->balance += $amount;
        $this->addTransaction("Deposit", $amount, true);
        return "Deposit of $$amount successful. New balance: $" . number_format($this->balance, 2);
    }

    // Withdraw function
    public function withdraw($amount) {
        if ($amount <= 0) {
            $this->addTransaction("Withdraw", $amount, false);
            return "Withdrawal failed: Invalid amount ($amount).";
        }
        if ($amount > $this->balance) {
            $this->addTransaction("Withdraw", $amount, false);
            return "Withdrawal failed: Insufficient funds.";
        }
        $this->balance -= $amount;
        $this->addTransaction("Withdraw", $amount, true);
        return "Withdrawal of $$amount successful. New balance: $" . number_format($this->balance, 2);
    }

    // Check balance
    public function checkBalance() {
        return $this->balance;
    }

    // Get account information
    public function getAccountInfo() {
        return [
            "Account Number" => $this->accountNumber,
            "Account Holder" => $this->accountHolderName,
            "Account Type" => $this->accountType,
            "Current Balance" => number_format($this->balance, 2)
        ];
    }

    // Get transaction history
    public function getTransactionHistory() {
        return $this->transactionHistory;
    }

    // Helper to add transactions
    private function addTransaction($type, $amount, $success) {
        $this->transactionHistory[] = [
            "type" => $type,
            "amount" => $amount,
            "balance_after" => $this->balance,
            "timestamp" => date("Y-m-d H:i:s"),
            "success" => $success
        ];
    }
}


// === Test Scenarios ===
echo "=== Personal Banking System ===\n\n";

$account1 = new BankAccount("ACC001", "Alice Johnson", 1500.75, "Savings");


echo "Account Created: ACC001 - Alice Johnson, Balance: $1500.75\n";


// Test deposits
echo $account1->deposit(200.50) . "\n";

// Test withdrawals
echo $account1->withdraw(100.00) . "\n";
// Show account info
echo "\n=== Account Information ===\n";
foreach ($account1->getAccountInfo() as $key => $value) {
    echo "$key: $value\n";
}

// Show transaction history
echo "\n=== Transaction History for ACC001 ===\n";
$history = $account1->getTransactionHistory();
$count = 1;
foreach ($history as $t) {
    $sign = $t["type"] == "Deposit" ? "+" : "-";
    $status = $t["success"] ? "Success" : "Failed";
    echo "$count. {$t['type']}: {$sign}$" . number_format($t["amount"], 2) .
         " (Balance: $" . number_format($t["balance_after"], 2) . ", $status at {$t['timestamp']})\n";
    $count++;
}
?>
