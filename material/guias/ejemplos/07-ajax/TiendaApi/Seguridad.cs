// Guía 7: creación y validación del token JWT, y filtro que exige un rol en cada endpoint.
using System.Security.Claims;
using System.Text;
using Microsoft.IdentityModel.JsonWebTokens;
using Microsoft.IdentityModel.Tokens;

class Tokens
{
    private readonly SymmetricSecurityKey clave;
    private readonly string emisor;
    private readonly JsonWebTokenHandler manejador = new();

    public Tokens(IConfiguration cfg)
    {
        var texto = cfg["Jwt:Clave"] ?? "";
        if (Encoding.UTF8.GetByteCount(texto) < 32)
            throw new InvalidOperationException("Jwt:Clave debe tener al menos 32 caracteres.");
        clave = new SymmetricSecurityKey(Encoding.UTF8.GetBytes(texto));
        emisor = cfg["Jwt:Emisor"] ?? "TiendaApi";
    }

    public string Crear(int id, string usuario, string rol, DateTime expira) =>
        manejador.CreateToken(new SecurityTokenDescriptor
        {
            Issuer = emisor,
            Audience = emisor,
            Subject = new ClaimsIdentity([
                new Claim("sub", id.ToString()),
                new Claim("usuario", usuario),
                new Claim("rol", rol)]),
            Expires = expira,
            SigningCredentials = new SigningCredentials(clave, SecurityAlgorithms.HmacSha256)
        });

    // Devuelve los datos del token si la firma, el emisor y la fecha de expiración son válidos.
    public async Task<ClaimsIdentity?> Validar(string token)
    {
        var resultado = await manejador.ValidateTokenAsync(token, new TokenValidationParameters
        {
            ValidIssuer = emisor,
            ValidAudience = emisor,
            IssuerSigningKey = clave,
            ClockSkew = TimeSpan.FromSeconds(30)
        });
        return resultado.IsValid ? resultado.ClaimsIdentity : null;
    }
}

static class Seguridad
{
    // Uso: app.MapGet(...).RequiereRol();                    cualquier usuario con token válido
    //      app.MapPost(...).RequiereRol("administrador");     solo ese rol
    public static RouteHandlerBuilder RequiereRol(this RouteHandlerBuilder endpoint, params string[] roles) =>
        endpoint.AddEndpointFilter(async (contexto, siguiente) =>
        {
            var http = contexto.HttpContext;
            var encabezado = http.Request.Headers.Authorization.ToString();
            if (!encabezado.StartsWith("Bearer "))
                return Results.Unauthorized();                                   // 401: no envió token

            var tokens = http.RequestServices.GetRequiredService<Tokens>();
            var identidad = await tokens.Validar(encabezado["Bearer ".Length..]);
            if (identidad is null)
                return Results.Unauthorized();                                   // 401: token falso o vencido

            var rol = identidad.FindFirst("rol")?.Value ?? "";
            if (roles.Length > 0 && !roles.Contains(rol))
                return Results.Json(new { mensaje = $"El rol {rol} no puede hacer esta operación." },
                                    statusCode: StatusCodes.Status403Forbidden); // 403: sin permiso

            http.User = new ClaimsPrincipal(identidad);
            return await siguiente(contexto);
        });
}
