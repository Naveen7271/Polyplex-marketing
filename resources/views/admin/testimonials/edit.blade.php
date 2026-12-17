<x-admin.layout :page-title="'Edit Testimonial'" :breadcrumbs="['Dashboard' => route('admin.dashboard'), 'Testimonials' => route('admin.testimonials.index'), 'Edit' => route('admin.testimonials.edit', $testimonial)]">

    <form action="{{ route('admin.testimonials.update', $testimonial) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('admin.testimonials._form', ['testimonial' => $testimonial])
    </form>

</x-admin.layout>
