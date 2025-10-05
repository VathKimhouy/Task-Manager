<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Task Manager</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-white p-10">

<div class="w-[95%] mx-auto">
    <h1 class="text-3xl font-bold mb-5 text-center text-[#151141]">Task Management Report List</h1>
    @if (session('success'))
        <div id="success-message"  class="fixed top-5 right-5 bg-green-100 border border-green-400 text-green-700 px-4 py-2 rounded shadow-lg transition-opacity duration-500 z-50">
            {{ session('success') }}
        </div>
    @endif
    <!-- Add or Edit Task Form -->
    <form 
        action="{{ isset($task) ? route('tasks.update', $task->id) : route('tasks.store') }}" 
        method="POST" 
        class="grid grid-cols-6 gap-2 mb-5 bg-[#151141] p-4 rounded shadow"
    >
        @csrf
        @if(isset($task))
            @method('PUT')
        @endif

        <!-- Date -->
        <input 
            type="date" 
            name="date" 
            value="{{ old('date', $task->date ?? '') }}" 
            class="border text-[#151141] bg-white p-2 rounded" 
            required
        >

        <!-- Title -->
        <input 
            type="text" 
            name="title" 
            value="{{ old('title', $task->title ?? '') }}" 
            placeholder="Task title" 
            class="border bg-[#151141] text-white p-2 rounded" 
            required
        >

        <!-- Description -->
        <textarea 
            name="description" 
            placeholder="Task description" 
            class="border bg-[#151141] text-white p-2 rounded col-span-1 h-[42px] resize-none"
        >{{ old('description', $task->description ?? '') }}</textarea>

        <!-- Status -->
        <select 
            name="status" 
            class="border p-2 rounded bg-[#151141] text-white" 
            required
        >
            @php
                $statuses = ['New', 'In Progress', 'Waiting for Approval', 'Done'];
            @endphp
            @foreach($statuses as $status)
                <option value="{{ $status }}" 
                    {{ (old('status', $task->status ?? '') == $status) ? 'selected' : '' }}>
                    {{ $status }}
                </option>
            @endforeach
        </select>

        <!-- Hours -->
        <input 
            type="number" 
            step="1" 
            name="hours" 
            value="{{ old('hours', $task->hours ?? '') }}" 
            placeholder="Hours"  
            class="border bg-[#151141] text-white p-2 rounded"
        >

        <!-- Submit -->
        <button 
            type="submit" 
            class="px-4 py-2 rounded text-[#151141] bg-white hover:bg-[#383374] hover:text-white"
        >
            {{ isset($task) ? 'Update Task' : 'Save' }}
        </button>
    </form>

    <!-- Task List -->
    <table class="w-full bg-white rounded shadow">
        <thead class="bg-gray-200">
            <tr>
                <th class="p-2 text-left">Date</th>
                <th class="p-2 text-left">Title</th>
                <th class="p-2 text-left">Description</th>
                <th class="p-2 text-left">Status</th>
                <th class="p-2 text-left">Hours</th>
                <th class="p-2 text-center">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tasks as $task)
                <tr class="border-t">
                    <td class="p-2">{{ $task->date }}</td>
                    <td class="p-2">{{ $task->title }}</td>
                    <td class="p-2 w-[30%]">{{ $task->description }}</td>
                    <td class="p-2">{{ $task->status }}</td>
                    <td class="p-2">{{ $task->hours }}</td>
                    <td class="p-2 flex gap-4 justify-center items-center">

                        <!-- Edit (Prefill Form) -->
                        <a 
                            href="{{ route('tasks.edit', $task->id) }}" 
                            class="bg-green-500 text-white px-2 py-1 rounded hover:bg-green-600"
                        >
                            Update
                        </a>

                        <!-- Delete -->
                        <form 
                            action="{{ route('tasks.destroy', $task->id) }}" 
                            method="POST"
                            onsubmit="return confirm('Are you sure you want to delete this task?');"
                        >
                            @csrf
                            @method('DELETE')
                            <button 
                                type="submit" 
                                class="bg-red-500 text-white px-2 py-1 rounded hover:bg-red-600"
                            >
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

</div>

</body>
    <script>
        // Hide the message after 5 seconds
        setTimeout(() => {
            const message = document.getElementById('success-message');
            if (message) {
                message.style.opacity = '0';
                setTimeout(() => message.remove(), 200); // remove after fade-out
            }
        }, 2000);
    </script>
</html>
