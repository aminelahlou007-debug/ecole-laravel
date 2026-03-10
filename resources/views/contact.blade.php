@extends('layouts.app')

@section('title', 'Contact - École La Plume')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-6">
            <form>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" placeholder="name@example.com">
                </div>

                <div class="mb-3">
                    <label for="message" class="form-label">Message</label>
                    <textarea class="form-control" id="message" rows="5"></textarea>
                </div>

                <button type="submit" class="btn btn-primary btn-sm">Envoyer</button>
            </form>
        </div>
    </div>
@endsection