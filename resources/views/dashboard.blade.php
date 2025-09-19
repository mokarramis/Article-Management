@extends('layout')
@section('content')

<main class="login-form">
  <div class="cotainer">
      <div class="row justify-content-center">

          <div class="col-md-8">
              <div class="card">
                  <div class="card-header">Notification Lists</div>
                  <div class="card-body">
                      <ul id="notifications">
                            @foreach(auth()->user()->notifications as $notification)
                                <li>{{ $notification->data['title'] }} - 
                                    {{ $notification->data['author'] }} -
                                    {{ $notification->data['published_at'] }}
                                </li>
                            @endforeach
                        </ul>

                    </div>

                  </div>
              </div>
          </div>
      </div>
  </div>
</main>


@vite(['resources/js/app.js'])
<meta name="user-id" content="{{ auth()->id() }}">

<script>
    window.addEventListener('load', function() {
        const userId = document.querySelector('meta[name="user-id"]').content;

        Echo.private(`App.Models.User.${userId}`)
            .notification((notification) => {
                console.log(notification);
                const list = document.getElementById('notifications');
                const li = document.createElement('li');
                li.innerText = `${notification.title} - ${notification.author} - ${notification.published_at}`;
                list.prepend(li);
            });
    });
</script>



@endsection

