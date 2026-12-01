-- Add support for 24-hour in-person payment holds without dropping existing data.
-- Existing registrations remain confirmed and are marked no_aplica because their
-- historical payment status cannot be inferred safely.

ALTER TABLE `inscripciones`
  MODIFY `estado` ENUM('pendiente_pago', 'confirmada', 'cancelada')
    NOT NULL DEFAULT 'confirmada',
  ADD COLUMN `estado_pago` ENUM('no_aplica', 'pendiente', 'pagado', 'caducado', 'cancelado')
    NOT NULL DEFAULT 'no_aplica' AFTER `estado`,
  ADD COLUMN `fecha_limite_pago` DATETIME NULL AFTER `estado_pago`,
  ADD COLUMN `importe_total` DECIMAL(8,2) NULL AFTER `fecha_limite_pago`,
  ADD INDEX `idx_inscripciones_pago_expira`
    (`estado`, `estado_pago`, `fecha_limite_pago`);
