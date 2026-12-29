@extends('layouts.admin')

@section('title', 'Tạo Đề thi thử N5 mới — Nihongo N5 AI')
@section('page-title', 'Biên soạn Đề thi thử N5 tích hợp AI')

@section('content')
    @include('admin.exams.partials.builder-form', [
        'formAction' => route('admin.exams.store'),
        'isEdit' => false,
    ])
@endsection
