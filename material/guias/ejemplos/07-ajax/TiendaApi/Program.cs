// Guía 7: el servicio de la Guía 6 con inicio de sesión (JWT), roles y CORS para la página PHP.
using MySqlConnector;

var builder = WebApplication.CreateBuilder(args);

// Una sola fuente de conexiones para toda la aplicación (reutiliza las conexiones abiertas).
var cadena = builder.Configuration.GetConnectionString("Tienda")
    ?? throw new InvalidOperationException("Falta ConnectionStrings:Tienda en appsettings.json");
builder.Services.AddSingleton(new MySqlDataSource(cadena));
builder.Services.AddSingleton<Tokens>();

// CORS: el navegador solo deja que la página PHP llame al servicio si su origen está en esta lista.
var origenes = builder.Configuration.GetSection("Cors:Origenes").Get<string[]>() ?? ["http://localhost"];
builder.Services.AddCors(o => o.AddDefaultPolicy(p => p.WithOrigins(origenes).AllowAnyHeader().AllowAnyMethod()));

var app = builder.Build();
app.UseCors();

app.MapGet("/", () => "TiendaApi funcionando. Pruebe /api/productos");

// POST /api/login  { "usuario": "...", "clave": "..." }  ->  { token, nombre, rol, expira }
app.MapPost("/api/login", async (MySqlDataSource db, Tokens tokens, Credenciales c) =>
{
    await using var con = await db.OpenConnectionAsync();
    await using var cmd = new MySqlCommand(
        "SELECT id, nombre, clave_hash, rol FROM usuarios WHERE usuario = @u AND activo = 1", con);
    cmd.Parameters.AddWithValue("@u", c.Usuario ?? "");
    await using var r = await cmd.ExecuteReaderAsync();
    // BCrypt verifica los hash $2y$ que genera password_hash() de PHP.
    if (!await r.ReadAsync() || !BCrypt.Net.BCrypt.Verify(c.Clave ?? "", r.GetString(2)))
        return Results.Unauthorized();
    var expira = DateTime.UtcNow.AddHours(2);
    var token = tokens.Crear(r.GetInt32(0), c.Usuario!, r.GetString(3), expira);
    return Results.Ok(new { token, nombre = r.GetString(1), rol = r.GetString(3), expira });
});

// GET /api/categorias
app.MapGet("/api/categorias", async (MySqlDataSource db) =>
{
    await using var con = await db.OpenConnectionAsync();
    await using var cmd = new MySqlCommand("SELECT id, nombre FROM categorias ORDER BY nombre", con);
    await using var r = await cmd.ExecuteReaderAsync();
    var lista = new List<Categoria>();
    while (await r.ReadAsync())
        lista.Add(new Categoria(r.GetInt32(0), r.GetString(1)));
    return Results.Ok(lista);
}).RequiereRol();

// GET /api/productos?buscar=texto
app.MapGet("/api/productos", async (MySqlDataSource db, string? buscar) =>
{
    await using var con = await db.OpenConnectionAsync();
    await using var cmd = new MySqlCommand(
        Sql.Productos + " WHERE p.nombre LIKE @b OR p.codigo = @c ORDER BY p.nombre", con);
    cmd.Parameters.AddWithValue("@b", $"%{buscar}%");
    cmd.Parameters.AddWithValue("@c", buscar ?? "");
    return Results.Ok(await Sql.LeerProductos(cmd));
}).RequiereRol();

// GET /api/productos/5
app.MapGet("/api/productos/{id:int}", async (MySqlDataSource db, int id) =>
{
    var p = await Sql.BuscarProducto(db, id);
    return p is null ? Results.NotFound() : Results.Ok(p);
}).RequiereRol();

// POST /api/productos
app.MapPost("/api/productos", async (MySqlDataSource db, ProductoEntrada e) =>
{
    var errores = e.Validar();
    if (errores.Count > 0) return Results.ValidationProblem(errores);
    await using var con = await db.OpenConnectionAsync();
    await using var cmd = new MySqlCommand(
        @"INSERT INTO productos (codigo, nombre, categoria_id, proveedor_id, precio, stock, vence)
          VALUES (@codigo, @nombre, @cat, @prov, @precio, @stock, @vence)", con);
    e.CargarParametros(cmd);
    try
    {
        await cmd.ExecuteNonQueryAsync();
    }
    catch (MySqlException ex) when (ex.ErrorCode == MySqlErrorCode.DuplicateKeyEntry)
    {
        return Results.Conflict(new { mensaje = $"Ya existe un producto con el código {e.Codigo?.Trim().ToUpperInvariant()}." });
    }
    catch (MySqlException ex) when (ex.ErrorCode == MySqlErrorCode.NoReferencedRow2)
    {
        return Results.BadRequest(new { mensaje = "La categoría o el proveedor no existen." });
    }
    var nuevo = await Sql.BuscarProducto(db, (int)cmd.LastInsertedId);
    return Results.Created($"/api/productos/{cmd.LastInsertedId}", nuevo);
}).RequiereRol("administrador", "inventario");

// PUT /api/productos/5
app.MapPut("/api/productos/{id:int}", async (MySqlDataSource db, int id, ProductoEntrada e) =>
{
    var errores = e.Validar();
    if (errores.Count > 0) return Results.ValidationProblem(errores);
    await using var con = await db.OpenConnectionAsync();
    await using var cmd = new MySqlCommand(
        @"UPDATE productos SET codigo=@codigo, nombre=@nombre, categoria_id=@cat, proveedor_id=@prov,
          precio=@precio, stock=@stock, vence=@vence WHERE id=@id", con);
    e.CargarParametros(cmd);
    cmd.Parameters.AddWithValue("@id", id);
    try
    {
        // Sin «UseAffectedRows» MySqlConnector cuenta las filas encontradas, aunque no cambien.
        return await cmd.ExecuteNonQueryAsync() == 0 ? Results.NotFound() : Results.NoContent();
    }
    catch (MySqlException ex) when (ex.ErrorCode == MySqlErrorCode.DuplicateKeyEntry)
    {
        return Results.Conflict(new { mensaje = $"Ya existe un producto con el código {e.Codigo?.Trim().ToUpperInvariant()}." });
    }
    catch (MySqlException ex) when (ex.ErrorCode == MySqlErrorCode.NoReferencedRow2)
    {
        return Results.BadRequest(new { mensaje = "La categoría o el proveedor no existen." });
    }
}).RequiereRol("administrador", "inventario");

// DELETE /api/productos/5
app.MapDelete("/api/productos/{id:int}", async (MySqlDataSource db, int id) =>
{
    await using var con = await db.OpenConnectionAsync();
    await using var cmd = new MySqlCommand("DELETE FROM productos WHERE id=@id", con);
    cmd.Parameters.AddWithValue("@id", id);
    try
    {
        return await cmd.ExecuteNonQueryAsync() == 0 ? Results.NotFound() : Results.NoContent();
    }
    catch (MySqlException ex) when (ex.ErrorCode == MySqlErrorCode.RowIsReferenced2)
    {
        return Results.Conflict(new { mensaje = "El producto tiene movimientos de inventario: no se puede eliminar." });
    }
}).RequiereRol("administrador");

app.Run();

// ---------------------------------------------------------------- tipos de datos
record Credenciales(string? Usuario, string? Clave);

record Categoria(int Id, string Nombre);

record Producto(int Id, string Codigo, string Nombre, int CategoriaId, string Categoria,
                decimal Precio, int Stock, DateOnly? Vence);

// Lo que el cliente envía al crear o modificar (sin Id).
record ProductoEntrada(string? Codigo, string? Nombre, int CategoriaId, int? ProveedorId,
                       decimal Precio, int Stock, DateOnly? Vence)
{
    public Dictionary<string, string[]> Validar()
    {
        var e = new Dictionary<string, string[]>();
        if (string.IsNullOrWhiteSpace(Codigo) || Codigo.Length > 20)
            e["codigo"] = ["El código es obligatorio y tiene como máximo 20 caracteres."];
        if (string.IsNullOrWhiteSpace(Nombre) || Nombre.Length > 100)
            e["nombre"] = ["El nombre es obligatorio y tiene como máximo 100 caracteres."];
        if (Precio <= 0) e["precio"] = ["El precio debe ser mayor a cero."];
        if (Stock < 0) e["stock"] = ["El stock no puede ser negativo."];
        return e;
    }

    public void CargarParametros(MySqlCommand cmd)
    {
        cmd.Parameters.AddWithValue("@codigo", Codigo!.Trim().ToUpperInvariant());
        cmd.Parameters.AddWithValue("@nombre", Nombre!.Trim());
        cmd.Parameters.AddWithValue("@cat", CategoriaId);
        cmd.Parameters.AddWithValue("@prov", ProveedorId);
        cmd.Parameters.AddWithValue("@precio", Precio);
        cmd.Parameters.AddWithValue("@stock", Stock);
        cmd.Parameters.AddWithValue("@vence", Vence);
    }
}

// Consultas compartidas por varios endpoints.
static class Sql
{
    public const string Productos =
        @"SELECT p.id, p.codigo, p.nombre, p.categoria_id, c.nombre, p.precio, p.stock, p.vence
          FROM productos p JOIN categorias c ON c.id = p.categoria_id";

    public static async Task<List<Producto>> LeerProductos(MySqlCommand cmd)
    {
        await using var r = await cmd.ExecuteReaderAsync();
        var lista = new List<Producto>();
        while (await r.ReadAsync())
            lista.Add(new Producto(r.GetInt32(0), r.GetString(1), r.GetString(2), r.GetInt32(3), r.GetString(4),
                r.GetDecimal(5), r.GetInt32(6), r.IsDBNull(7) ? null : r.GetFieldValue<DateOnly>(7)));
        return lista;
    }

    public static async Task<Producto?> BuscarProducto(MySqlDataSource db, int id)
    {
        await using var con = await db.OpenConnectionAsync();
        await using var cmd = new MySqlCommand(Productos + " WHERE p.id = @id", con);
        cmd.Parameters.AddWithValue("@id", id);
        return (await LeerProductos(cmd)).FirstOrDefault();
    }
}
