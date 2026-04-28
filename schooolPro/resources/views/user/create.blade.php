
<!DOCTYPE html>
<html>
    <body>
        <form action={{ route('user.store' )}} method="post">
            @csrf
            {{-- select organisation --}}
            <div>
                <label for="organisation">Organisation:</label>
                <select name="organisation_id" id="organisation">
                    @foreach ($org as $id => $name)
                        <option value="{{ $id }}">{{ $name }}</option>
                    @endforeach
                </select>
            </div>
                <label for="name"><Fieldset></Fieldset>First Name:</label>
                <input type="text" id="fname" name="first_name" required>
            </div>
            <div>
            <label for="lname">Last Name:</label>
<input type="text" id="lname" name="last_name" required>
</div>

            <div>
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div>
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit">Create User</button>
        </form>
    </body>
</html>