<!doctype html>
<html>
<head><meta charset="utf-8"><title>Form Kalkulator</title></head>
<body>
    
    <form method="POST" action="{{ route('submitPost') }}">
        @csrf

        Angka 1: <input type="number" step="any" name="angka1" value="{{ old('angka1') }}"><br><br>

        Operator:
        <select name="opt">
            <option value="+">+</option>
            <option value="-">-</option>
            <option value="*">*</option>
            <option value="/">/</option>
        </select><br><br>

        Angka 2: <input type="number" step="any" name="angka2" value="{{ old('angka2') }}"><br><br>

        <button type="submit">Hasil</button>
    </form>
</body>
</html>
