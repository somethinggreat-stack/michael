<form method="GET" class="filters">
    <input type="search" name="q" value="{{ request('q') }}" placeholder="Search name, email, phone…">

    @if(!empty($statuses))
        <select name="status" onchange="this.form.submit()">
            <option value="">All statuses</option>
            @foreach($statuses as $s)
                <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst(str_replace('_', ' ', $s)) }}</option>
            @endforeach
        </select>
    @endif

    <button type="submit" class="btn btn-sm">Filter</button>

    @if(request('q') || request('status'))
        <a href="{{ url()->current() }}" class="btn btn-sm">Clear</a>
    @endif
</form>
