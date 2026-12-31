---
title: Books
description: Books I've read — a running index for myself and anyone curious.
---
@extends('_layouts.main')

@section('body')
    <article class="max-w-3xl mx-auto px-6 py-20">

        <div class="mb-14">
            <span class="font-mono text-[11px] uppercase tracking-widest text-cyan-600 dark:text-cyan-400">/books</span>
            <h1 class="font-sans font-bold text-gray-950 dark:text-gray-50 text-xl tracking-tight mt-3">Books I've read</h1>
            <p class="font-mono text-[12px] text-gray-500 dark:text-gray-400 mt-2">A running index — for me, and for anyone curious.</p>
        </div>

        @php
            // Add a book by appending an entry. Set 'status' to 'reading' or 'read';
            // 'author' and 'genre' are optional.
            $books = [
                ['title' => '1776', 'author' => 'David McCullough', 'status' => 'reading'],
                ['title' => 'Staff Engineer', 'author' => 'Will Larson', 'status' => 'reading'],
                ['title' => 'Almost Everything: Notes on Hope', 'author' => 'Anne Lamott', 'genre' => 'Non-fiction', 'status' => 'read'],
                ['title' => 'Bird by Bird', 'author' => 'Anne Lamott', 'genre' => 'Non-fiction', 'status' => 'read'],
            ];

            $sections = [
                'reading' => 'Currently Reading',
                'read'    => 'Read',
            ];
        @endphp

        <div class="space-y-14 max-w-2xl">

            @foreach ($sections as $status => $heading)
                @php $list = array_filter($books, fn ($book) => ($book['status'] ?? 'read') === $status); @endphp

                @if (count($list))
                    <section>
                        <h2 class="font-mono text-[11px] uppercase tracking-widest text-gray-500 dark:text-gray-400 mb-6">{{ $heading }}</h2>
                        <div class="space-y-5">
                            @foreach ($list as $book)
                                <div>
                                    <p class="font-serif text-[17px] text-gray-900 dark:text-gray-100"><em>{{ $book['title'] }}</em></p>
                                    @if (! empty($book['author']) || ! empty($book['genre']))
                                        <p class="font-mono text-[12px] text-gray-500 dark:text-gray-400 mt-1">
                                            {{ implode(' · ', array_filter([$book['author'] ?? null, $book['genre'] ?? null])) }}
                                        </p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endif
            @endforeach

        </div>

    </article>
@endsection
