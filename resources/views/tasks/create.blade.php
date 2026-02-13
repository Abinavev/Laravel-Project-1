<form method="POST" action="{{ route('tasks.store') }}">
    @csrf
    Title: <input type="text" name="title"><br>
    Description: <textarea name="description"></textarea><br>
    Status:
    <select name="status">
        <option value="Pending">Pending</option>
        <option value="Completed">Completed</option>
    </select><br>
    Due Date: <input type="date" name="due_date"><br>
    <button type="submit">Save</button>
</form>