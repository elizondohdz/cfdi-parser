# Prueba para ENEGENCE - CFDI 4.0 Generator & Validator

Solución para la generación y validación programática de CFDI 4.0
a partir de información estructurada en JSON.

## Características

- Generación programática de XML CFDI 4.0.
- Uso de `DOMDocument` para la construcción del XML.
- Cálculo de importes por concepto.
- Cálculo de bases e IVA.
- Cálculo de subtotal, impuestos trasladados y total.
- Validación del XML contra el esquema XSD oficial de CFDI 4.0.
- Identificación de errores de validación.
- Generación del XML como archivo.
- Tests automatizados.
- Ejecución mediante comando Artisan.

## Tecnologías

- PHP
- Laravel
- DOMDocument
- PHPUnit
- XML / XSD

## Requisitos

- PHP 8.4+
- Composer
- Extensión PHP `dom`
- Extensión PHP `libxml`

## Instalación

Clonar el repositorio:

```bash
git clone <REPOSITORY_URL>
cd cfdi-parser
```

Instalar dependencias:

```bash
composer install
```

Copiar el archivo de configuración:

```bash
cp .env.example .env
```

Generar Laravel key

```bash
php artisan key:generate
```

La lógica principal fué separada siguiendo Hexagonal Architecture (Repository-Pattern) en lugar de controladores

Data: Contiene los DTO
Services: Contiene la lógica

## Entrada

El proyecto utiliza un archivo JSON como fuente de informacion para construir el CFDI

El archivo ejemplo entregado por ENEGENCE se encuentra en 

```bash
resources/cfdi/input/cfdi.json
```

La información contiene los datos del comprobante, emisor, receptor y conceptos.

El JSON es transformado mediante CfdiDataFactory en objetos de datos utilizados por el resto del proceso.

## Generar CFDI

El proyecto incluye un comando Artisan para ejecutar el flujo

```bash
php artisan cfdi:generate
```

El flujo:

1. Lee el archivo JSON de entrada
2. Construye los objetos de datos del CFDI
3. Realiza los cálculos
4. Construye XML
5. Valida XML contra el XSD
6. Genera el archivo XML si la validación es existosa


El archivo generado se encuentra en:

```bash
storage/app/cfdi/generate/cfdi.xml
```

También es posible especificar archivos de entrada y salida

```bash
php artisan cfdi:generate \
    --input=resources/cfdi/input/cfdi.json \
    --output=storage/app/cfdi/generated/resultado.xml
```


##CfdiDataFactory

Transforma la información estructurada del JSON en los objetos de datos utilizados por la aplicación.

##CfdiCalculator

Responsable exclusivamente de los cálculos:

* Importe por concepto.
* Base gravable.
* IVA.
* Subtotal.
* Total de impuestos trasladados.
* Total del CFDI.

CfdiXmlBuilder

Construye programáticamente el documento XML utilizando DOMDocument.

CfdiXmlValidator

Valida el documento XML contra el esquema XSD de CFDI 4.0 y proporciona los errores encontrados cuando la validación falla.

CfdiService

Orquesta el flujo completo:

1. Calcula los conceptos.
2. Construye el XML.
3. Valida el XML.
4. Genera el archivo cuando la validación es exitosa.

GenerateCfdiCommand

Proporciona un punto de entrada ejecutable mediante Artisan para demostrar el flujo completo de generación.


## Tests

Para ejecutar todos los tests:

```bash
php artisan test
```

La suite de pruebas cubre principalmente:

* Cálculos del CFDI.
* Generación del XML.
* Validación contra XSD.
* Manejo de XML inválido.
* Flujo completo de CfdiService.
* Generación del archivo XML.
* Ejecución del comando Artisan.


# Alcance

Esta solución está enfocada en los requerimientos establecidos para la prueba técnica de generación y validación de CFDI 4.0.

Incluye:

* Generación programática de CFDI 4.0.
* Cálculo de importes e impuestos.
* Construcción del XML.
* Validación mediante XSD.
* Identificación de errores.
* Generación del archivo XML.
* Tests automatizados.

No incluye:

* Timbrado real.
* Integración con un PAC.
* Uso de credenciales de un PAC.
* Certificados .cer.
* Llaves privadas .key.
* Generación de un sello digital real.