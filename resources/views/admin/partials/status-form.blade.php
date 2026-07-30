<div class="panel">
    <div class="panel-head"><div class="panel-title">Stage &amp; Notes</div></div>
    <div class="panel-body">
        <form method="POST" action="{{ $action }}">
            @csrf
            @method('PATCH')

            <div class="field">
                <label for="status">Stage</label>
                <select id="status" name="status">
                    @foreach($statuses as $s)
                        <option value="{{ $s }}" @selected($row->status === $s)>{{ ucfirst(str_replace('_', ' ', $s)) }}</option>
                    @endforeach
                </select>
            </div>

            <div class="field">
                <label for="admin_notes">Internal notes</label>
                <textarea id="admin_notes" name="admin_notes" placeholder="Only you can see this.">{{ old('admin_notes', $row->admin_notes) }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary">Save</button>
        </form>
    </div>
</div>
