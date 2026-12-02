
<!DOCTYPE html>
<html>
<head>
    <title>Student Management</title>
</head>
<body>

    <h1>Student Management</h1>

    <a href="{{ route('students.create') }}">Create Student</a>

    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif

    @forelse($students as $student)

        <div>
            <h3>{{ $student->name }}</h3>

            <p>{{ $student->email }}</p>

            <a href="{{ route('students.show', $student->id) }}">
                View
            </a>

            |

            <a href="{{ route('students.edit', $student->id) }}">
                Edit
            </a>

            |

            <form
                action="{{ route('students.destroy', $student->id) }}"
                method="POST"
                style="display:inline;"
                onsubmit="return confirm('Are you sure you want to delete this student?')"
            >

                @csrf
                @method('DELETE')

                <button type="submit">Delete</button>

            </form>

        </div>

        <hr>

    @empty

        <p>No students found.</p>

    @endforelse

    {{ $students->links() }}

</body>
</html>

