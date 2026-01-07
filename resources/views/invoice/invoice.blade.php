<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <title>Learn2Drive - Invoice</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <style>
    body {
      font-family: 'Arial', sans-serif;
      margin: 0;
      padding: 20px;
      background: #f4f7f9;
      color: #333;
    }

    .invoice-container {
      max-width: 900px;
      margin: auto;
      background: #fff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
    }

    header {
      background-color: #ff9f1c;
      color: white;
      padding: 30px;
      border-radius: 8px 8px 0 0;
    }

    header h1 {
      margin: 0;
      font-size: 28px;
    }

    .logo {
      height: 50px;
      margin-bottom: 10px;
    }

    .invoice-details {
      display: flex;
      justify-content: space-between;
      margin-top: 15px;
    }

    .invoice-details p {
      margin: 4px 0;
    }

    .section {
      margin-top: 30px;
    }

    .section-title {
      font-weight: bold;
      margin-bottom: 10px;
      font-size: 18px;
      border-bottom: 1px solid #eee;
      padding-bottom: 5px;
    }

    address {
      font-style: normal;
      line-height: 1.6;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 15px;
    }

    table th,
    table td {
      text-align: left;
      padding: 12px 15px;
      border-bottom: 1px solid #e1e1e1;
    }

    table th {
      background-color: #f9f9f9;
      font-weight: bold;
    }

    .total-row {
      background: #f1f1f1;
      font-weight: bold;
    }

    .total-table {
      margin-top: 20px;
      float: right;
      width: 250px;
    }

    .note {
      margin-top: 25px;
      font-size: 14px;
      color: #555;
    }

    .contact-info {
      margin-top: 40px;
      font-size: 14px;
      color: #444;
    }

    .contact-info a {
      color: #ff9f1c;
      text-decoration: none;
    }

    .clearfix::after {
      content: "";
      display: table;
      clear: both;
    }
  </style>
</head>

<body>

  <div class="invoice-container">
    <header>
      <img src="{{ asset('web-assets/images/logo.png') }}" class="logo" alt="Learn2Drive">
      <div class="invoice-details">
        <div>
          <h1>Invoice</h1>
        </div>
        <div>
          <p><strong>Invoice No:</strong> #INV-{{ $booking->id }}</p>
          <p><strong>Date:</strong> {{ \Carbon\Carbon::parse($booking->created_at)->format('d/m/Y') }}</p>
        </div>
      </div>
    </header>

    <div class="section clearfix">
      <div style="width: 48%; float: left;">
        <div class="section-title">Student Information</div>
        <address>
          {{ $booking->user->user_name }}<br>
          {{ $booking->user->email }}<br>
          {{ $booking->user->cell_phone }}
        </address>
      </div>
      <div style="width: 48%; float: right;">
        <div class="section-title">Booking Details</div>
        <address>
          Package: {{ $booking->package->title }}<br>
          Date: {{ $booking->date }}<br>
          Time: {{ $booking->from_time }} - {{ $booking->to_time }}
        </address>
      </div>
    </div>

    <div class="section">
      <div class="section-title">Payment Breakdown</div>
      <table>
        <thead>
          <tr>
            <th>Description</th>
            <th>Due Date</th>
            <th>Amount</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($bookingPayments as $payment)
            <tr>
              <td>Payment #{{ $loop->iteration }}</td>
              <td>{{ \Carbon\Carbon::parse($payment->due_date)->format('d/m/Y') }}</td>
              <td>${{ number_format($payment->amount, 2) }}</td>
            </tr>
          @endforeach
          <tr class="total-row">
            <td>Total Amount Due</td>
            <td></td>
            <td>${{ number_format($bookingPayments->sum('amount'), 2) }}</td>
          </tr>
        </tbody>
      </table>
    </div>

    <div class="section clearfix">
      <div style="width: 48%; float: left;">
        <div class="section-title">Payment Information</div>
        <p>Method: {{ ucfirst($booking->payment_type) }}</p>
        <p>Status: Pending</p>
      </div>
      <div style="width: 48%; float: right;">
        <table class="total-table">
          <tr>
            <th>Total:</th>
            <td>${{ number_format($bookingPayments->sum('amount'), 2) }}</td>
          </tr>
        </table>
      </div>
    </div>

    <div class="note">
      <p><strong>NOTE:</strong> This is a computer-generated invoice and does not require a physical signature.</p>
    </div>

    <div class="contact-info">
      <p>If you have any questions, please contact:</p>
      <p>Email: <a href="mailto:support@Learn2Drive.com">support@Learn2Drive.com</a></p>
      <p>Phone: +1 (555) 987-6543</p>
    </div>
  </div>

</body>

</html>
