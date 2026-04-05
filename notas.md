# Notas do Dev

Framework que fiz pra entender como Laravel funciona por baixo.
O container com autowiring foi a parte mais legal de implementar.

Faltando:
- Event system
- Validation
- Pagination helper pro QueryBuilder
- Cache driver
- Session handler decente

O template engine compila @if e @foreach pra PHP puro.
O negocio do rate limit usa file cache, depois troco por redis.