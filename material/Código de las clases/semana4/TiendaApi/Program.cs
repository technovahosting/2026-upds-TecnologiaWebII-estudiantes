using Microsoft.AspNetCore.Authentication.JwtBearer;
using Microsoft.IdentityModel.Tokens;
using MySqlConnector;
using TiendaApi.Datos;
using TiendaApi.Modelos;
using TiendaApi.Seguridad;

var builder = WebApplication.CreateBuilder(args);

// 1. Base de datos: una sola fuente de conexiones para toda la aplicación (clase 17).
builder.Services.AddSingleton(new MySqlDataSource(
    builder.Configuration.GetConnectionString("Tienda")!));
builder.Services.AddSingleton<ProductoRepositorio>();
builder.Services.AddSingleton<UsuarioRepositorio>();
builder.Services.AddSingleton<TokenServicio>();

// 2. Descripción del servicio en /openapi/v1.json (clase 17).
builder.Services.AddOpenApi();

// 3. CORS: solo el sitio PHP puede llamar al servicio desde el navegador (clase 18).
string[] origenes = builder.Configuration.GetSection("Cors:Origenes").Get<string[]>() ?? [];
builder.Services.AddCors(o => o.AddPolicy("sitioPhp", p => p
    .WithOrigins(origenes)
    .WithHeaders("Content-Type", "Authorization")
    .WithMethods("GET", "POST", "PUT", "DELETE")));

// 4. JWT y roles (clase 19). Sin clave, el servicio no arranca (mejor que fallar después).
SymmetricSecurityKey llave = TokenServicio.Llave(builder.Configuration);
builder.Services.AddAuthentication(JwtBearerDefaults.AuthenticationScheme)
    .AddJwtBearer(o =>
    {
        o.MapInboundClaims = false;   // conserva los nombres cortos: sub, name, role
        o.TokenValidationParameters = new TokenValidationParameters
        {
            ValidIssuer = builder.Configuration["Jwt:Emisor"],
            ValidAudience = builder.Configuration["Jwt:Audiencia"],
            IssuerSigningKey = llave,
            NameClaimType = "name",
            RoleClaimType = "role",
            ClockSkew = TimeSpan.FromMinutes(1),
        };
    });
builder.Services.AddAuthorizationBuilder()
    .AddPolicy("lectura", p => p.RequireRole("administrador", "vendedor", "inventario"))
    .AddPolicy("inventario", p => p.RequireRole("administrador", "inventario"))
    .AddPolicy("administrador", p => p.RequireRole("administrador"));

var app = builder.Build();

if (app.Environment.IsDevelopment())
{
    app.MapOpenApi();
}

app.UseCors("sitioPhp");
app.UseAuthentication();
app.UseAuthorization();

// POST /api/login: verifica la contraseña con el hash que guardó PHP y entrega un token.
app.MapPost("/api/login", async (LoginEntrada datos, UsuarioRepositorio usuarios, TokenServicio tokens) =>
{
    Usuario? u = await usuarios.BuscarActivoAsync(datos.Usuario ?? "");
    if (u is null || !BCrypt.Net.BCrypt.Verify(datos.Clave ?? "", u.ClaveHash))
    {
        return Results.Json(new { error = "Usuario o contraseña incorrectos." },
            statusCode: StatusCodes.Status401Unauthorized);
    }
    var (token, vence) = tokens.Crear(u);
    return Results.Ok(new { token, vence, usuario = u.NombreUsuario, nombre = u.Nombre, rol = u.Rol });
})
.AllowAnonymous()
.WithSummary("Inicia sesión y devuelve un token JWT");

// Productos: leer lo puede cualquier rol; crear y modificar, administrador e inventario;
// eliminar, solo el administrador.
var productos = app.MapGroup("/api/productos").RequireAuthorization("lectura");

productos.MapGet("/", async (string? q, ProductoRepositorio repo) =>
    Results.Ok(await repo.ListarAsync(q)))
    .WithSummary("Lista los productos; ?q= busca por nombre o código");

productos.MapGet("/existe", async (string codigo, int? excepto, ProductoRepositorio repo) =>
    Results.Ok(new { existe = await repo.ExisteCodigoAsync(codigo, excepto) }))
    .WithSummary("Indica si un código ya está registrado");

productos.MapGet("/{id:int}", async (int id, ProductoRepositorio repo) =>
    await repo.ObtenerAsync(id) is Producto p
        ? Results.Ok(p)
        : Results.NotFound(new { error = $"No existe el producto {id}." }))
    .WithSummary("Obtiene un producto");

productos.MapPost("/", async (ProductoEntrada datos, ProductoRepositorio repo) =>
{
    var errores = datos.Validar();
    if (errores.Count > 0)
    {
        return Results.ValidationProblem(errores);
    }
    try
    {
        int id = await repo.CrearAsync(datos);
        return Results.Created($"/api/productos/{id}", await repo.ObtenerAsync(id));
    }
    catch (MySqlException e) when (e.ErrorCode == MySqlErrorCode.DuplicateKeyEntry)
    {
        return Results.Conflict(new { error = $"Ya existe un producto con el código {datos.Codigo}." });
    }
    catch (MySqlException e) when (e.ErrorCode == MySqlErrorCode.NoReferencedRow2)
    {
        return Results.BadRequest(new { error = "La categoría o el proveedor no existe." });
    }
})
.RequireAuthorization("inventario")
.WithSummary("Registra un producto");

productos.MapPut("/{id:int}", async (int id, ProductoEntrada datos, ProductoRepositorio repo) =>
{
    var errores = datos.Validar();
    if (errores.Count > 0)
    {
        return Results.ValidationProblem(errores);
    }
    try
    {
        return await repo.ModificarAsync(id, datos)
            ? Results.NoContent()
            : Results.NotFound(new { error = $"No existe el producto {id}." });
    }
    catch (MySqlException e) when (e.ErrorCode == MySqlErrorCode.DuplicateKeyEntry)
    {
        return Results.Conflict(new { error = $"Ya existe otro producto con el código {datos.Codigo}." });
    }
    catch (MySqlException e) when (e.ErrorCode == MySqlErrorCode.NoReferencedRow2)
    {
        return Results.BadRequest(new { error = "La categoría o el proveedor no existe." });
    }
})
.RequireAuthorization("inventario")
.WithSummary("Modifica un producto (el stock no cambia)");

productos.MapDelete("/{id:int}", async (int id, ProductoRepositorio repo) =>
{
    try
    {
        return await repo.EliminarAsync(id)
            ? Results.NoContent()
            : Results.NotFound(new { error = $"No existe el producto {id}." });
    }
    catch (MySqlException e) when (e.ErrorCode == MySqlErrorCode.RowIsReferenced2)
    {
        return Results.Conflict(new { error = "El producto tiene movimientos de inventario: no se puede eliminar." });
    }
})
.RequireAuthorization("administrador")
.WithSummary("Elimina un producto sin movimientos");

app.MapGet("/api/categorias", async (ProductoRepositorio repo) =>
    Results.Ok(await repo.ListarCategoriasAsync()))
    .RequireAuthorization("lectura")
    .WithSummary("Lista las categorías");

app.Run();
