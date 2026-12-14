@extends('layouts.app')

@section('head')
    <title>Blog | Li-Mat Soft Solutions</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .page-header {
            background-color: #0e113a;
            padding: 5rem 0;
            text-align: center;
            color: #fff;
        }
        .page-header h1 {
            font-size: 3rem;
            margin-bottom: 0.5rem;
            font-weight: 800;
        }
        .breadcrumb {
            font-size: 1rem;
            opacity: 0.8;
        }
        .blog-section {
            padding: 6rem 0;
            background-color: #fdfdfd;
            text-align: center;
        }
        .blog-section h2 {
            font-size: 2.2rem;
            color: #0A0C2B;
            margin-bottom: 1rem;
            font-weight: 800;
        }
        .blog-section .subtitle {
            color: #f1c40f;
            font-weight: 700;
            margin-bottom: 0.5rem;
            display: block;
            text-transform: uppercase;
        }
        .empty-blog {
            margin-top: 4rem;
            padding: 4rem;
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            display: inline-block;
            max-width: 600px;
        }
        .empty-blog i {
            font-size: 4rem;
            color: #ddd;
            margin-bottom: 1.5rem;
        }
        .empty-blog p {
            color: #888;
            font-size: 1.1rem;
        }
    </style>
@endsection

@section('content')
    <div class="page-header">
        <div class="container">
            <h1>Blog</h1>
            <div class="breadcrumb">Home » Blog</div>
        </div>
    </div>

    <section class="blog-section">
        <div class="container">
            <span class="subtitle">Latest Blog</span>
            <h2>Let’s Check Some Latest Blog</h2>
            
            <div class="empty-blog">
                <i class="fa-solid fa-newspaper"></i>
                <p>New blog posts are coming soon. Stay tuned for exciting updates!</p>
            </div>
        </div>
    </section>
@endsection
