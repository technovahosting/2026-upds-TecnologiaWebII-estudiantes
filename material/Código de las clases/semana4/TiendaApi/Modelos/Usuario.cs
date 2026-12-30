namespace TiendaApi.Modelos;

// Fila de la tabla usuarios (la misma que usa la aplicación PHP).
public record Usuario(int Id, string Nombre, string NombreUsuario, string ClaveHash, string Rol);

// Cuerpo de POST /api/login: { "usuario": "...", "clave": "..." }
public record LoginEntrada(string? Usuario, string? Clave);
