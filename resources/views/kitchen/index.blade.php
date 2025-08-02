@extends('layouts.app')

@section('content')
<div class="container">
  <h1>Kitchen Display</h1>
  <div id="orders"></div>
</div>
@endsection

@push('scripts')
<script src="https://js.pusher.com/7.2/pusher.min.js"></script>
{{--  <script src="{{ mix('js/app.js') }}"></script>  --}}
<script>
  Pusher.logToConsole = false;
  window.Echo.channel('kitchen')
    .listen('OrderCreated', ({ id, table, items }) => {
      const html = `
        <div class="card mb-3" id="order-${id}">
          <div class="card-header">
            Order #${id} — Table ${table}
            <button onclick="markDone(${id})" class="btn btn-sm btn-success float-end">Done</button>
          </div>
          <ul class="list-group list-group-flush">
            ${items.map(i=>`<li class="list-group-item">${i.quantity}× ${i.name} ${i.note?`(<em>${i.note}</em>)`:''}</li>`).join('')}
          </ul>
        </div>
      `;
      document.getElementById('orders').insertAdjacentHTML('beforeend', html);
    });

  function markDone(id) {
    fetch(`/kitchen/complete/${id}`, { method: 'POST', headers:{'X-CSRF-TOKEN':'{{ csrf_token() }}'} })
      .then(()=> document.getElementById(`order-${id}`).remove());
  }
</script>
@endpush
