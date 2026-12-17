<x-admin.layout :page-title="'Add Testimonial'" :breadcrumbs="['Dashboard' => route('admin.dashboard'), 'Testimonials' => route('admin.testimonials.index'), 'Add New' => route('admin.testimonials.create')]">

    <form action="{{ route('admin.testimonials.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('admin.testimonials._form', ['testimonial' => null])
    </form>

</x-admin.layout>
