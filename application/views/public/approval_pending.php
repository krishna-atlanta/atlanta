<!DOCTYPE html>
<html>
<head>
    <title>Account Approval Pending</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
        }
        .card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            text-align: center;
            width: 400px;
        }
        button {
            background: #007bff;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background: #0056b3;
        }
        .msg {
            margin-top: 15px;
            color: green;
        }
    </style>
</head>
<body>
    <div class="card">
        <h2>Account Pending Approval</h2>
        <p>Your account has been verified, but it’s waiting for admin approval.</p>
        <form action="<?= base_url('auth/resend_approval_email'); ?>" method="post">
            <input type="hidden" name="email" value="<?= $email; ?>">
            <button type="submit">Resend Approval Email</button>
        </form>

        <?php if($this->session->flashdata('resend_msg')): ?>
            <p class="msg"><?= $this->session->flashdata('resend_msg'); ?></p>
        <?php endif; ?>
    </div>
</body>
</html>
