<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to {{ config('app.name') }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7fa;
            padding: 20px;
            line-height: 1.6;
        }
        
        .email-container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        .email-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 40px 30px;
            text-align: center;
            color: #ffffff;
        }
        
        .email-header h1 {
            font-size: 28px;
            font-weight: 600;
            margin-bottom: 10px;
        }
        
        .email-header p {
            font-size: 16px;
            opacity: 0.9;
        }
        
        .email-body {
            padding: 40px 30px;
            color: #333333;
        }
        
        .greeting {
            font-size: 20px;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 20px;
        }
        
        .message {
            font-size: 16px;
            color: #555555;
            margin-bottom: 20px;
        }
        
        .user-info {
            background-color: #f8f9fa;
            border-left: 4px solid #667eea;
            padding: 20px;
            margin: 30px 0;
            border-radius: 6px;
        }
        
        .user-info h3 {
            font-size: 16px;
            color: #2c3e50;
            margin-bottom: 15px;
            font-weight: 600;
        }
        
        .user-info-item {
            display: flex;
            padding: 8px 0;
            border-bottom: 1px solid #e9ecef;
        }
        
        .user-info-item:last-child {
            border-bottom: none;
        }
        
        .user-info-label {
            font-weight: 600;
            color: #495057;
            min-width: 120px;
        }
        
        .user-info-value {
            color: #6c757d;
        }
        
        .features {
            margin: 30px 0;
        }
        
        .features h3 {
            font-size: 18px;
            color: #2c3e50;
            margin-bottom: 20px;
            font-weight: 600;
        }
        
        .feature-item {
            display: flex;
            align-items: flex-start;
            margin-bottom: 20px;
        }
        
        .feature-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            flex-shrink: 0;
        }
        
        .feature-icon svg {
            width: 20px;
            height: 20px;
            fill: #ffffff;
        }
        
        .feature-content h4 {
            font-size: 16px;
            color: #2c3e50;
            margin-bottom: 5px;
            font-weight: 600;
        }
        
        .feature-content p {
            font-size: 14px;
            color: #6c757d;
            line-height: 1.5;
        }
        
        .cta-button {
            display: inline-block;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #ffffff;
            text-decoration: none;
            padding: 14px 35px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            margin: 20px 0;
            transition: transform 0.2s;
        }
        
        .cta-button:hover {
            transform: translateY(-2px);
        }
        
        .help-section {
            background-color: #f8f9fa;
            padding: 25px;
            border-radius: 8px;
            margin-top: 30px;
            text-align: center;
        }
        
        .help-section h4 {
            font-size: 16px;
            color: #2c3e50;
            margin-bottom: 10px;
            font-weight: 600;
        }
        
        .help-section p {
            font-size: 14px;
            color: #6c757d;
            margin-bottom: 15px;
        }
        
        .help-section a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
        }
        
        .email-footer {
            background-color: #2c3e50;
            padding: 30px;
            text-align: center;
            color: #ffffff;
        }
        
        .social-links {
            margin: 20px 0;
        }
        
        .social-links a {
            display: inline-block;
            margin: 0 10px;
            width: 36px;
            height: 36px;
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            line-height: 36px;
            text-align: center;
            color: #ffffff;
            text-decoration: none;
            transition: background-color 0.3s;
        }
        
        .social-links a:hover {
            background-color: rgba(255, 255, 255, 0.2);
        }
        
        .footer-text {
            font-size: 13px;
            color: #95a5a6;
            margin-top: 15px;
            line-height: 1.6;
        }
        
        .footer-links {
            margin-top: 15px;
        }
        
        .footer-links a {
            color: #95a5a6;
            text-decoration: none;
            margin: 0 10px;
            font-size: 13px;
        }
        
        .footer-links a:hover {
            color: #ffffff;
        }
        
        @media only screen and (max-width: 600px) {
            .email-header {
                padding: 30px 20px;
            }
            
            .email-header h1 {
                font-size: 24px;
            }
            
            .email-body {
                padding: 30px 20px;
            }
            
            .user-info-item {
                flex-direction: column;
            }
            
            .user-info-label {
                margin-bottom: 5px;
            }
        }
    </style>
</head>
<body>
    <div class="email-container">
        <!-- Header -->
        <div class="email-header">
            <h1>Welcome to {{ config('app.name') }}!</h1>
            <p>We're excited to have you on board</p>
        </div>
        
        <!-- Body -->
        <div class="email-body">
            <p class="greeting">Hi {{ $user->name }},</p>
            
            <p class="message">
                Thank you for joining {{ config('app.name') }}! We're thrilled to have you as part of our community. 
                Your account has been successfully created, and you're now ready to explore everything we have to offer.
            </p>
            
            <!-- User Information -->
            <div class="user-info">
                <h3>Your Account Details</h3>
                <div class="user-info-item">
                    <span class="user-info-label">Name:</span>
                    <span class="user-info-value">{{ $user->name }}</span>
                </div>
                <div class="user-info-item">
                    <span class="user-info-label">Email:</span>
                    <span class="user-info-value">{{ $user->email }}</span>
                </div>
                <div class="user-info-item">
                    <span class="user-info-label">Member Since:</span>
                    <span class="user-info-value">{{ $user->created_at->format('F d, Y') }}</span>
                </div>
            </div>
            
            <!-- Features Section -->
            <div class="features">
                <h3>What You Can Do Next</h3>
                
                <div class="feature-item">
                    <div class="feature-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                            <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                        </svg>
                    </div>
                    <div class="feature-content">
                        <h4>Complete Your Profile</h4>
                        <p>Add more details to your profile to personalize your experience and connect with others.</p>
                    </div>
                </div>
                
                <div class="feature-item">
                    <div class="feature-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                        </svg>
                    </div>
                    <div class="feature-content">
                        <h4>Explore Features</h4>
                        <p>Discover all the powerful tools and features designed to help you achieve your goals.</p>
                    </div>
                </div>
                
                <div class="feature-item">
                    <div class="feature-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                            <path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/>
                        </svg>
                    </div>
                    <div class="feature-content">
                        <h4>Stay Connected</h4>
                        <p>Get updates, tips, and exclusive content delivered straight to your inbox.</p>
                    </div>
                </div>
            </div>
            
            <!-- Call to Action -->
            <center>
                <a href="{{ url('/dashboard') }}" class="cta-button">Get Started Now</a>
            </center>
            
            <!-- Help Section -->
            <div class="help-section">
                <h4>Need Help Getting Started?</h4>
                <p>Our support team is here to help you every step of the way.</p>
                <a href="{{ url('/support') }}">Visit Help Center</a> | 
                <a href="mailto:support@{{ config('app.domain', 'example.com') }}">Contact Support</a>
            </div>
        </div>
        
        <!-- Footer -->
        <div class="email-footer">
            <div class="social-links">
                <a href="#">📘</a>
                <a href="#">🐦</a>
                <a href="#">📸</a>
                <a href="#">💼</a>
            </div>
            
            <p class="footer-text">
                © {{ date('Y') }} {{ config('app.name') }}. All rights reserved.<br>
                123 Business Street, Suite 100, City, State 12345
            </p>
            
            <div class="footer-links">
                <a href="{{ url('/privacy-policy') }}">Privacy Policy</a>
                <a href="{{ url('/terms') }}">Terms of Service</a>
                <a href="{{ url('/unsubscribe') }}">Unsubscribe</a>
            </div>
        </div>
    </div>
</body>
</html>