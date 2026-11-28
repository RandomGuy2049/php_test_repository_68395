<?php
// PHP class for a bank client
class BankClient
{
    // Variables to hold client information
    private $name;
    private $accountNumber;
    private $balance;

    // Constructor to initialize the client information
    public function __construct($name, $accountNumber, $balance)
    {
        $this->name = $name;
        $this->accountNumber = $accountNumber;
        $this->balance = $balance;
    }

    // Getter methods to retrieve client information
    public function getName()
    {
        return $this->name;
    } 

    public function getAccountNumber()
    {
        return $this->accountNumber;
    }

    public function getBalance()
    {
        return $this->balance;
    }

    // Setter methods to update client information
    public function setName($name)
    {
        $this->name = $name;
    }

    public function setAccountNumber($accountNumber)
    {
        $this->accountNumber = $accountNumber;
    }

    public function setBalance($balance)
    {
        $this->balance = $balance;
    }

    // Other methods for client operations
    public function deposit($amount)
    {
        $this->balance += $amount;
    }

    public function withdraw($amount)
    {
        if ($this->balance >= $amount) {
            $this->balance -= $amount;
        }
    }
}

$construct = new BankClient(
    "John Doe",
    "123456789",
    1000.00
);

echo "Client Name: " . $construct->getName() . "<br>";
echo "Account Number: " . $construct->getAccountNumber() . "<br>"; 
echo "Balance: $" . $construct->getBalance() . "<br>";

if ($construct->getBalance() >= 500) {
    echo "You have sufficient balance to make a withdrawal.<br>";
} else {
    echo "Insufficient balance for withdrawal.<br>";
}

$newclient = new BankClient(
    "Jane Smith",
    "987654321",
    500.00
);

echo "Client Name: " . $newclient->getName() . "<br>";
echo "Account Number: " . $newclient->getAccountNumber() . "<br>";
echo "Balance: $" . $newclient->getBalance() . "<br>";

$newclient2 = new BankClient(
    "Alice Johnson",
    "456789123",
    2000.00
);

echo "Client Name: " . $newclient2->getName() . "<br>";
echo "Account Number: " . $newclient2->getAccountNumber() . "<br>";
echo "Balance: $" . $newclient2->getBalance() . "<br>";