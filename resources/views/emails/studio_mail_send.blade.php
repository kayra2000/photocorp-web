<!DOCTYPE html>
<html>
<head>
    <title>Company Created</title>
</head>
<body>
    <h2>Hello {{ $company->contact_person }},</h2>
    <p>Your company account (<strong>{{ $company->company_name }}</strong>) has been created successfully.</p>
    
    <p><strong>Email:</strong> {{ $company->email_id }}</p>
    <p><strong>Temporary Password:</strong> {{ $plainPassword }}</p>

    <p>Please login using the button below:</p>

    <p>
        <a href="{{ $loginUrl }}" style="padding: 10px 15px; background: #3490dc; color: white; text-decoration: none;">Login Now</a>
    </p>

    <p>Thank you!</p>
</body>
</html>
