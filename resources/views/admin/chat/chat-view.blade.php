@extends('layout.admin.master')

@section('content')
    <div class="container">
        <h4>Chat for Booking #{{ $booking->id }}</h4>

        <div>
            <strong>User:</strong> {{ $booking->user->f_name . ' ' . $booking->user->l_name }} <br>
            <strong>Instructor:</strong> {{ $booking->instructor->f_name . ' ' . $booking->instructor->l_name }}
        </div>

        <div id="chatMessages"
            style="border: 1px solid #ccc; height: 300px; overflow-y: scroll; padding: 10px; margin-top: 15px;">
            @foreach ($messages as $message)
                <div>
                    <strong>{{ class_basename($message->sender_type) }}:</strong>
                    @if ($message->type === 'image')
                        <img src="{{ asset('storage/message-images/' . $message->message) }}" style="max-height: 80px;">
                    @else
                        {{ $message->message }}
                    @endif
                </div>
            @endforeach
        </div>


    </div>
@endsection
