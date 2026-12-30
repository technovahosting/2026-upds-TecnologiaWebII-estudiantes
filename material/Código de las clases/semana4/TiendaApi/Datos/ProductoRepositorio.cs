using MySqlConnector;
using TiendaApi.Modelos;

namespace TiendaApi.Datos;

// Todo el SQL de productos y categorías está aquí, como ProductoRepositorio en PHP.
public class ProductoRepositorio
{
    private const string Consulta = """
        SELECT p.id, p.codigo, p.nombre, p.categoria_id, c.nombre AS categoria,
               p.proveedor_id, p.precio, p.stock, p.vence
        FROM productos p
        JOIN categorias c ON c.id = p.categoria_id
        """;

    private readonly MySqlDataSource _db;

    public ProductoRepositorio(MySqlDataSource db)
    {
        _db = db;
    }

    public async Task<List<Producto>> ListarAsync(string? texto)
    {
        await using var cn = await _db.OpenConnectionAsync();
        await using var cmd = new MySqlCommand(
            Consulta + " WHERE p.nombre LIKE @texto OR p.codigo LIKE @texto ORDER BY p.nombre LIMIT 100", cn);
        cmd.Parameters.AddWithValue("@texto", "%" + (texto ?? "").Trim() + "%");
        await using var rd = await cmd.ExecuteReaderAsync();
        var lista = new List<Producto>();
        while (await rd.ReadAsync())
        {
            lista.Add(Leer(rd));
        }
        return lista;
    }

    public async Task<Producto?> ObtenerAsync(int id)
    {
        await using var cn = await _db.OpenConnectionAsync();
        await using var cmd = new MySqlCommand(Consulta + " WHERE p.id = @id", cn);
        cmd.Parameters.AddWithValue("@id", id);
        await using var rd = await cmd.ExecuteReaderAsync();
        return await rd.ReadAsync() ? Leer(rd) : null;
    }

    public async Task<bool> ExisteCodigoAsync(string codigo, int? exceptoId)
    {
        await using var cn = await _db.OpenConnectionAsync();
        await using var cmd = new MySqlCommand(
            "SELECT COUNT(*) FROM productos WHERE codigo = @codigo AND id <> @excepto", cn);
        cmd.Parameters.AddWithValue("@codigo", codigo.Trim());
        cmd.Parameters.AddWithValue("@excepto", exceptoId ?? 0);
        return Convert.ToInt64(await cmd.ExecuteScalarAsync()) > 0;
    }

    public async Task<int> CrearAsync(ProductoEntrada p)
    {
        await using var cn = await _db.OpenConnectionAsync();
        await using var cmd = new MySqlCommand("""
            INSERT INTO productos (codigo, nombre, categoria_id, proveedor_id, precio, stock, vence)
            VALUES (@codigo, @nombre, @categoria, @proveedor, @precio, @stock, @vence)
            """, cn);
        AgregarParametros(cmd, p);
        cmd.Parameters.AddWithValue("@stock", p.Stock);
        await cmd.ExecuteNonQueryAsync();
        return (int)cmd.LastInsertedId;
    }

    // Devuelve false si no existe un producto con ese id.
    public async Task<bool> ModificarAsync(int id, ProductoEntrada p)
    {
        await using var cn = await _db.OpenConnectionAsync();
        await using var cmd = new MySqlCommand("""
            UPDATE productos
            SET codigo = @codigo, nombre = @nombre, categoria_id = @categoria,
                proveedor_id = @proveedor, precio = @precio, vence = @vence
            WHERE id = @id
            """, cn);
        AgregarParametros(cmd, p);
        cmd.Parameters.AddWithValue("@id", id);
        await cmd.ExecuteNonQueryAsync();
        return await ExisteAsync(cn, id);
    }

    public async Task<bool> EliminarAsync(int id)
    {
        await using var cn = await _db.OpenConnectionAsync();
        await using var cmd = new MySqlCommand("DELETE FROM productos WHERE id = @id", cn);
        cmd.Parameters.AddWithValue("@id", id);
        return await cmd.ExecuteNonQueryAsync() > 0;
    }

    public async Task<List<Categoria>> ListarCategoriasAsync()
    {
        await using var cn = await _db.OpenConnectionAsync();
        await using var cmd = new MySqlCommand("SELECT id, nombre FROM categorias ORDER BY nombre", cn);
        await using var rd = await cmd.ExecuteReaderAsync();
        var lista = new List<Categoria>();
        while (await rd.ReadAsync())
        {
            lista.Add(new Categoria(rd.GetInt32(0), rd.GetString(1)));
        }
        return lista;
    }

    private static void AgregarParametros(MySqlCommand cmd, ProductoEntrada p)
    {
        cmd.Parameters.AddWithValue("@codigo", p.Codigo!.Trim());
        cmd.Parameters.AddWithValue("@nombre", p.Nombre!.Trim());
        cmd.Parameters.AddWithValue("@categoria", p.CategoriaId);
        cmd.Parameters.AddWithValue("@proveedor", p.ProveedorId);
        cmd.Parameters.AddWithValue("@precio", p.Precio);
        cmd.Parameters.AddWithValue("@vence", p.Vence);
    }

    // UPDATE informa las filas cambiadas, no las encontradas: si el usuario guarda
    // sin cambiar nada, devuelve 0 aunque el producto exista. Por eso se consulta aparte.
    private static async Task<bool> ExisteAsync(MySqlConnection cn, int id)
    {
        await using var cmd = new MySqlCommand("SELECT COUNT(*) FROM productos WHERE id = @id", cn);
        cmd.Parameters.AddWithValue("@id", id);
        return Convert.ToInt64(await cmd.ExecuteScalarAsync()) > 0;
    }

    private static Producto Leer(MySqlDataReader rd) => new(
        rd.GetInt32("id"),
        rd.GetString("codigo"),
        rd.GetString("nombre"),
        rd.GetInt32("categoria_id"),
        rd.GetString("categoria"),
        rd.IsDBNull(rd.GetOrdinal("proveedor_id")) ? null : rd.GetInt32("proveedor_id"),
        rd.GetDecimal("precio"),
        rd.GetInt32("stock"),
        rd.IsDBNull(rd.GetOrdinal("vence")) ? null : rd.GetDateOnly("vence"));
}
