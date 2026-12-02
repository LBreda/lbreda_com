---
title: Home
language: en
show_title: false
---
@extends('_layouts.main')

@section('body')
    <div class="home-hero">
        <div class="container mx-auto home-hero-inner">
            <img src="/assets/images/foto.jpg" class="home-portrait" alt="Portrait of Lorenzo">
            <h2>I'm Lorenzo.<br>I solve problems.</h2>
        </div>
    </div>
    <div class="container mx-auto grid grid-cols-1 sm:grid-cols-3 sm:gap-4 px-2">

        <x-box title="Analysis and Design">
            <x-p>
                A complicated process, repetitive tasks, information that's difficult to manage: good software
                can often make everyday work simpler.
            </x-p>
            <x-p>
                I'll work with you to understand your needs and find the right solution, choosing from
                existing tools or designing a new one.
            </x-p>
            <x-p>
                I bring over ten years of experience in digitizing industrial and administrative processes.
            </x-p>
        </x-box>

        <x-box title="Software Development">
            <x-p>
                I build web applications with the people who will use them and the work they need to do in mind.
            </x-p>
            <x-p>
                My experience in web development helps me create well-documented software that's easy to use
                on computers and mobile devices, and easy to maintain over time.
            </x-p>
        </x-box>

        <x-box title="Consulting">
            <x-p>
                Do you have an IT project to start or move forward? I can help you clarify your ideas,
                plan the work and prepare the necessary documentation.
            </x-p>
            <x-p>
                I also support your team through the more challenging tasks, helping you approach them
                with greater clarity and decide how to proceed.
            </x-p>
        </x-box>
    </div>
@endsection
