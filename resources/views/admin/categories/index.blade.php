@extends('admin.layouts.main')

@section('content')
<div class="content-wrapper">
    <!-- Заголовок и хлебные крошки -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Категории</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('admin.main.index') }}">Главная</a></li>
                        <li class="breadcrumb-item active">Категории</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Основной контент -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    Категории
                </div>
            </div>
        </div>
    </section>
</div>
@endsection