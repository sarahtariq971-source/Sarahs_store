@extends('layouts.app')

@section('title', 'About - Sarah\'s Store')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-lg-8 mx-auto text-center">
            <h1 class="display-4 fw-bold" style="font-family: 'Playfair Display', serif; color: #7B9E8F;">About Sarah's Store</h1>
            <div class="divider mx-auto" style="width: 80px; height: 3px; background: #D4A5A5; margin: 1rem auto; border-radius: 10px;"></div>
        </div>
    </div>
    
    <div class="row mt-5 align-items-center">
        <div class="col-md-6">
            <img src="https://media.istockphoto.com/id/1496613385/photo/smiling-confident-latin-woman-looking-at-camera.jpg?s=612x612&w=0&k=20&c=rDn837m8OMd_uN8_hduEScGzARZznKFWfn45kQJ2j7A=" 
                 alt="About us" 
                 class="img-fluid rounded-4 shadow-lg">
        </div>
        <div class="col-md-6 mt-4 mt-md-0">
            <h3 style="font-family: 'Playfair Display', serif; color: #3D2C1E;">Our Story</h3>
            <p class="text-muted" style="line-height: 1.8;">
                Sarah's Store was born from a passion for handmade crafts and a desire to share beautiful, 
                unique creations with the world. Every item in our store is carefully curated and crafted 
                with love by skilled artisans.
            </p>
            <p class="text-muted" style="line-height: 1.8;">
                We believe in sustainability, quality, and the beauty of handmade items. Each piece tells 
                a story and carries the warmth of human touch.
            </p>
            <div class="row mt-4 g-4">
                <div class="col-sm-4">
                    <div class="text-center">
                        <h3 class="fw-bold" style="color: #7B9E8F;">100+</h3>
                        <small class="text-muted">Happy Customers</small>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="text-center">
                        <h3 class="fw-bold" style="color: #7B9E8F;">50+</h3>
                        <small class="text-muted">Handmade Products</small>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="text-center">
                        <h3 class="fw-bold" style="color: #7B9E8F;">10+</h3>
                        <small class="text-muted">Artisans</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection