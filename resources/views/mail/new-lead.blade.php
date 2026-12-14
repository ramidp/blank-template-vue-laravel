<x-mail::message>
# New {{ $form }} lead

<x-mail::table>
| Field | Value |
|:------|:------|
@foreach ($fields as $key => $value)
| {{ \Illuminate\Support\Str::headline($key) }} | {{ str_replace(["\r", "\n", '|'], [' ', ' ', '/'], $value) }} |
@endforeach
</x-mail::table>

<x-mail::button :url="$adminUrl">
Open the admin
</x-mail::button>
</x-mail::message>
