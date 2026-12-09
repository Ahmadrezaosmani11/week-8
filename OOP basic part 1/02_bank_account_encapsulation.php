<?php
// Week 5 – Bank Account Encapsulation: private balance, controlled deposit/withdraw
declare(strict_types=1);
session_start();

function e(string $v): string { return htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); }

class BankAccount
{
    private float $balance;

    public function __construct(private string $owner, float $openingBalance = 0.0)
    {
        if ($openingBalance < 0) {
            throw new InvalidArgumentException('Opening balance cannot be negative.');
        }
        $this->balance = $openingBalance;
    }

    public function getOwner(): string { return $this->owner; }

    public function getBalance(): float { return $this->balance; }

    public function deposit(float $amount): void
    {
        if ($amount <= 0) {
            throw new InvalidArgumentException('Deposit amount must be greater than zero.');
        }
        $this->balance += $amount;
    }

    public function withdraw(float $amount): void
    {
        if ($amount <= 0) {
            throw new InvalidArgumentException('Withdrawal amount must be greater than zero.');
        }
        if ($amount > $this->balance) {
            throw new RuntimeException('Insufficient funds: the balance cannot become negative.');
        }
        $this->balance -= $amount;
    }
}

// The object is rebuilt on every request, so the balance is kept in the session
$account = new BankAccount('Ahmad Zia', (float) ($_SESSION['balance'] ?? 1000.0));
$message = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = is_string($_POST['action'] ?? null) ? $_POST['action'] : '';
    $raw = is_string($_POST['amount'] ?? null) ? trim($_POST['amount']) : '';

    try {
        if ($action === 'reset') {
            $account = new BankAccount('Ahmad Zia', 1000.0);
            $message = 'Account reset to 1,000.00.';
        } elseif (!is_numeric($raw)) {
            throw new InvalidArgumentException('Amount must be a number.');
        } elseif ($action === 'deposit') {
            $account->deposit((float) $raw);
            $message = 'Deposited ' . number_format((float) $raw, 2) . '.';
        } elseif ($action === 'withdraw') {
            $account->withdraw((float) $raw);
            $message = 'Withdrew ' . number_format((float) $raw, 2) . '.';
        } else {
            throw new InvalidArgumentException('Unknown action.');
        }
    } catch (InvalidArgumentException | RuntimeException $ex) {
        $error = $ex->getMessage();
    }
    $_SESSION['balance'] = $account->getBalance();
}

// Scripted demonstration of rejected operations
$demo = [];
$test = new BankAccount('Demo', 100);
foreach ([['deposit', 50], ['withdraw', 30], ['deposit', -10], ['withdraw', 500], ['withdraw', 0]] as [$op, $amt]) {
    try {
        $test->$op((float) $amt);
        $demo[] = [$op, $amt, 'OK', $test->getBalance()];
    } catch (InvalidArgumentException | RuntimeException $ex) {
        $demo[] = [$op, $amt, $ex->getMessage(), $test->getBalance()];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bank Account Encapsulation</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<main class="card">
    <p class="back"><a href="../index.php">← All labs</a></p>
    <h1>Bank Account – Encapsulation</h1>
    <p class="muted">The balance is <code>private</code>. Outside code can only change it through <code>deposit()</code> and <code>withdraw()</code>, which enforce the rules. <code>$account->balance = 5</code> would cause a fatal error.</p>

    <?php if ($message !== ''): ?><div class="success"><?= e($message) ?></div><?php endif; ?>
    <?php if ($error !== ''): ?><div class="error"><?= e($error) ?></div><?php endif; ?>

    <h2>Owner: <?= e($account->getOwner()) ?></h2>
    <p style="font-size:1.6rem"><strong><?= number_format($account->getBalance(), 2) ?></strong> AFN</p>

    <form method="post" action="">
        <label for="amount">Amount</label>
        <input type="text" id="amount" name="amount" placeholder="e.g. 250">
        <button type="submit" name="action" value="deposit">Deposit</button>
        <button type="submit" name="action" value="withdraw" class="danger">Withdraw</button>
        <button type="submit" name="action" value="reset" class="light">Reset</button>
    </form>

    <h2>Scripted test (starting balance 100)</h2>
    <table>
        <tr><th>Operation</th><th>Amount</th><th>Result</th><th>Balance after</th></tr>
        <?php foreach ($demo as [$op, $amt, $res, $bal]): ?>
            <tr><td><?= e($op) ?>()</td><td><?= $amt ?></td><td><?= e($res) ?></td><td><?= number_format($bal, 2) ?></td></tr>
        <?php endforeach; ?>
    </table>
</main>
</body>
</html>
