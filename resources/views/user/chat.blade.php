@extends('layout.web.master')

@section('content')

    {{-- Flash messages --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Nav --}}
    <section class="mt-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <nav class="navbar navbar-expand-lg navbar-light bg-light">
                        <div class="container-fluid">
                            <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
                                <ul class="navbar-nav">
                                    <li class="nav-item">
                                        <a class="nav-link" href="{{ route('user.profile') }}">Profile</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" href="{{ route('user.bookings') }}">Bookings</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" href="{{ route('user.invoices') }}">Invoices</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </nav>
                </div>
            </div>
        </div>
    </section>

    {{-- Chat Section --}}
    <div class="card mb-3">
        <div class="card-header">
            <h4>Chat for Booking #{{ $booking->id }}</h4>
            <div>
                <strong>User:</strong> {{ $booking->user->f_name . ' ' . $booking->user->l_name }} <br>
                <strong>Instructor:</strong> {{ $booking->instructor->f_name . ' ' . $booking->instructor->l_name }}
            </div>
        </div>

        <div class="card-body">
            {{-- Chat area --}}
            <div id="chatArea-{{ $booking->id }}" style="max-height: 400px; overflow-y: auto;">
                @foreach ($messages as $message)
                    <div class="mb-2">
                        <strong>{{ class_basename($message->sender_type) }}:</strong>
                        @if ($message->type === 'image')
                            <br><img src="{{ asset('storage/message-images/' . $message->message) }}"
                                style="max-height: 80px;">
                        @else
                            <p>{{ $message->message }}</p>
                        @endif
                        <div class="text-muted small">{{ $message->created_at->format('d M Y, h:i A') }}</div>
                    </div>
                @endforeach
            </div>

            {{-- Chat form --}}
            <form class="chat-form mt-3" data-booking_id="{{ $booking->id }}" action="{{ route('user.chat.send') }}"
                method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="booking_id" value="{{ $booking->id }}">
                <div class="input-group">
                    <input type="text" name="message" class="form-control" placeholder="Type your message..." required>
                    <button type="submit" class="btn btn-primary">Send</button>
                </div>
            </form>
        </div>
    </div>




    <script>
        const AUTH_USER_ID = {{ auth()->id() }};
        const PUSHER_KEY = "{{ env('PUSHER_APP_KEY') }}";
        const PUSHER_CLUSTER = "{{ env('PUSHER_APP_CLUSTER') }}";

        let bookingId = @json($booking->id);

        function initChatChannel(bookingId) {
            Pusher.logToConsole = true;

            const pusher = new Pusher(PUSHER_KEY, {
                cluster: PUSHER_CLUSTER,
                authEndpoint: "{{ route('pusherAuth') }}",
                auth: {
                    headers: {
                        'X-CSRF-Token': '{{ csrf_token() }}'
                    }
                }
            });

            const channelName = `private-learn2drive.${bookingId}`;
            const channel = pusher.subscribe(channelName);

            channel.bind('new-message', function(data) {
                const msg = data.message;
                const chatBox = $('#chatArea-' + bookingId);

                if (!msg) return;

                const sender = msg.sender_type === 'App\\Models\\Instructor' ? 'Instructor' : 'User';

                const bubble = `
                <div class="mb-2">
                    <strong>${sender}:</strong>
                    ${msg.type === 'image'
                        ? `<br><img src="${msg.message}" style="max-width: 200px;">`
                        : `<p>${msg.message}</p>`}
                    <div class="text-muted small">${new Date(msg.created_at).toLocaleString()}</div>
                </div>
            `;

                chatBox.append(bubble).scrollTop(chatBox[0].scrollHeight);
            });

        }

        $(document).on('submit', '.chat-form', function(e) {
            e.preventDefault();

            const form = $(this);
            const formData = new FormData(this);

            $.ajax({
                url: form.attr('action'),
                method: 'POST',
                data: formData,
                contentType: false,
                processData: false,
                success: function(res) {
                    form[0].reset();

                    const chatBox = $('#chatArea-' + bookingId);
                    const bubble = `
                    <div class="mb-2">
                        <strong>You:</strong>
                        ${res.message.type === 'image'
                            ? `<br><img src="${res.message_url}" style="max-width: 200px;">`
                            : `<p>${res.message.message}</p>`}
                        <div class="text-muted small">${new Date(res.message.created_at).toLocaleString()}</div>
                    </div>
                `;
                    chatBox.append(bubble).scrollTop(chatBox[0].scrollHeight);
                },
                error: function() {
                    alert('Message failed to send.');
                }
            });
        });

        $(document).ready(function() {
            initChatChannel(bookingId);
        });
    </script>



@endsection
