<div class="card p-2 text-center small my-md-3">
    <b>USERS ONLINE: {{ App\Models\User\User::where('last_seen', '>=', Carbon\Carbon::now()->subMinutes(5))->count() }}</b>
</div>
