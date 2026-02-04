<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Waiting for Approval</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Arial', sans-serif;
        }
        .approval-container {
            background: white;
            padding: 50px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            max-width: 600px;
            text-align: center;
        }
        .icon-container {
            background: #ffc107;
            width: 100px;
            height: 100px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 30px;
        }
        .icon-container svg {
            width: 50px;
            height: 50px;
            fill: white;
        }
        h1 {
            color: #333;
            margin-bottom: 20px;
            font-size: 28px;
            font-weight: bold;
        }
        p {
            color: #666;
            font-size: 16px;
            margin-bottom: 30px;
        }
        .contact-info {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin-top: 30px;
        }
        .contact-info h5 {
            color: #333;
            margin-bottom: 15px;
        }
        .contact-item {
            margin: 10px 0;
            color: #555;
        }
        .contact-item strong {
            color: #667eea;
        }
        .btn-home {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 25px;
            text-decoration: none;
            display: inline-block;
            margin-top: 20px;
            transition: transform 0.3s;
        }
        .btn-home:hover {
            transform: translateY(-2px);
            color: white;
        }
    </style>
</head>
<body>
    <div class="approval-container">
        <div class="icon-container">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
            </svg>
        </div>
        
        <h1>Account Pending Approval</h1>
        <p>
            Your supplier account has been successfully registered and is currently awaiting admin approval. 
            You will receive an email notification once your account has been reviewed and approved.
        </p>
        
        <div class="alert alert-warning" role="alert">
            <strong>⏳ Please wait</strong> - The approval process typically takes 24-48 hours.
        </div>
        
        <div class="contact-info">
            <h5>Need Help?</h5>
            <p>If you have any questions or concerns, please contact the administrator:</p>
            <div class="contact-item">
                <strong>📞 Phone:</strong> 8939994952
            </div>
            <div class="contact-item">
                <strong>📧 Email:</strong> juzersavoy10@gmail.com
            </div>
        </div>
        
        <a href="index.php" class="btn-home">Return to Home</a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
