@extends('admin.layout')

@section('admin-title')
    {{ $order->id ? 'Edit' : 'Create' }} Ko-Fi Shop Order
@endsection

@section('admin-content')
    {!! breadcrumbs(['Admin Panel' => 'admin', 'Ko-Fi Shop Orders' => 'admin/supporter/rewards', $order->id ? 'Edit' : 'Create' => $order->id ? 'admin/supporter/kofi/shop_orders/edit/' . $order->id : 'admin/supporter/kofi/shop_orders/create']) !!}

    {!! Form::open(['url' => 'admin/supporter/rewards/ko-fi/shop-order/' . ($order->id ? 'edit/' . $order->id : 'create'), 'method' => 'post']) !!}

    <h3>Ko-Fi Shop Order</h3>
    <p>Here you can create an association between a Ko-Fi Shop item and an on-site reward.</p>

    <div class="form-group">
        {!! Form::label('direct_link_code', 'Direct Link Code') !!} {!! add_help('This is the numbers in a Ko-Fi shop item url. Example: https://ko-fi.com/s/723d885b82 -> 723d885b82') !!}
        {!! Form::text('direct_link_code', $order->direct_link_code, ['class' => 'form-control', 'placeholder' => 'Direct Link Code (Example: 723d885b82)']) !!}
    </div>

    @include('widgets._loot_select', ['loots' => $order->id ? $order->reward : null, 'showLootTables' => true, 'showRaffles' => true])

    <div class="text-right">
        {!! Form::submit('Create', ['class' => 'btn btn-primary']) !!}
    </div>

    {!! Form::close() !!}

    @include('widgets._loot_select_row', ['showLootTables' => true, 'showRaffles' => true])
@endsection

@section('scripts')
    @parent
    @include('js._loot_js', ['showLootTables' => true, 'showRaffles' => true])
@endsection
