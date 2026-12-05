<h2>New enquiry from devlints.com</h2>

<p><strong>Name:</strong> {{ $data['first_name'] }} {{ $data['last_name'] }}</p>
<p><strong>Email:</strong> {{ $data['email'] }}</p>
<p><strong>Phone:</strong> {{ $data['phone'] ?? '—' }}</p>
<p><strong>Company:</strong> {{ $data['company'] ?? '—' }}</p>
<p><strong>Business type:</strong> {{ $data['industry'] ?? '—' }}</p>
<p><strong>Message:</strong></p>
<p>{{ $data['message'] }}</p>
