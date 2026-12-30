using MySqlConnector;
using TiendaApi.Modelos;

namespace TiendaApi.Datos;

public class UsuarioRepositorio
{
    private readonly MySqlDataSource _db;

    public UsuarioRepositorio(MySqlDataSource db)
    {
        _db = db;
    }

    // Solo devuelve usuarios activos: un usuario dado de baja no puede pedir token.
    public async Task<Usuario?> BuscarActivoAsync(string usuario)
    {
        await using var cn = await _db.OpenConnectionAsync();
        await using var cmd = new MySqlCommand("""
            SELECT id, nombre, usuario, clave_hash, rol
            FROM usuarios
            WHERE usuario = @usuario AND activo = 1
            """, cn);
        cmd.Parameters.AddWithValue("@usuario", usuario.Trim());
        await using var rd = await cmd.ExecuteReaderAsync();
        if (!await rd.ReadAsync())
        {
            return null;
        }
        return new Usuario(rd.GetInt32(0), rd.GetString(1), rd.GetString(2), rd.GetString(3), rd.GetString(4));
    }
}
