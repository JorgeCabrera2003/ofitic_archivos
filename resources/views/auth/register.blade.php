<form action="{{ route('register.post') }}" method="POST">
    @csrf
    <div>
    <label for="username" class="block text-sm font-medium text-gray-700">Nombre de Usuario</label>
    <input type="text" id="username" name="username" placeholder="Tu nombre de usuario"
        class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
        required>
</div>

<div>
    <label for="cedula" class="block text-sm font-medium text-gray-700">Cédula</label>
    <input type="text" id="cedula" name="cedula" placeholder="Tu cédula"
        class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
        required>
</div>

    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Contraseña" required>
    <input type="password" name="password_confirmation" placeholder="Confirmar Contraseña" required>
    <select name="role">
        <option value="admin">Administrador</option>
        <option value="editor">Editor</option>
        <option value="user">Usuario</option>
    </select>
    <button type="submit">Registrarse</button>
</form>
