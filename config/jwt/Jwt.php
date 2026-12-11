<?php

namespace Config\jwt;

use DateTimeImmutable;
use Lcobucci\Clock\FrozenClock;
use Lcobucci\JWT\Configuration;
use Lcobucci\JWT\Signer\Hmac\Sha256;
use Lcobucci\JWT\Signer\Key\InMemory;
use Lcobucci\JWT\Validation\Constraint\IssuedBy;
use Lcobucci\JWT\Validation\Constraint\LooseValidAt;
use Lcobucci\JWT\Validation\Constraint\PermittedFor;
use Lcobucci\JWT\Validation\Constraint\SignedWith;
use Config\utils\Utils;

class Jwt
{
    private static $key = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9@';

    // Configuración con firma HMAC-SHA256 y llave fija (antes la llave cambiaba en cada llamada
    // porque se usaba password_hash, y por eso nunca se validaba la firma)
    private static function config(): Configuration
    {
        return Configuration::forSymmetricSigner(
            new Sha256(),
            InMemory::plainText(hash('sha256', self::$key))
        );
    }

    // Genera un token JWT para la autenticación
    public static function SignIn($data)
    {
        $config = self::config();
        $now = new DateTimeImmutable();
        return $config->builder()
            ->issuedBy('http://localhost')
            ->permittedFor(sha1(Utils::get_ip()))
            ->issuedAt($now)
            ->expiresAt($now->modify('+8 hours'))
            ->withClaim('data', $data)
            ->getToken($config->signer(), $config->signingKey())
            ->toString();
    }

    // Verifica firma, emisor, destinatario y vigencia del token
    public static function Check(string $generated)
    {
        try {
            $config = self::config();
            $token = $config->parser()->parse($generated);
            return $config->validator()->validate(
                $token,
                new SignedWith($config->signer(), $config->verificationKey()),
                new IssuedBy('http://localhost'),
                new PermittedFor(sha1(Utils::get_ip())),
                new LooseValidAt(new FrozenClock(new DateTimeImmutable()))
            );
        } catch (\Throwable $th) {
            return false;
        }
    }

    // Obtiene los datos almacenados en el token
    public static function GetData(string $generated)
    {
        return self::config()->parser()->parse($generated)->claims()->get('data');
    }
}
