@extends('layouts.admin')

@section('title', "Sửa Đề thi: {$exam->title} — Nihongo N5 AI")
@section('page-title', 'Chỉnh sửa Đề thi thử N5')

@section('content')
    @include('admin.exams.partials.builder-form', [
        'formAction' => route('admin.exams.update', $exam),
        'isEdit' => true,
        'exam' => $exam,
    ])
@endsection
