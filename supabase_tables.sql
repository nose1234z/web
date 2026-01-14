CREATE TABLE users (
  id uuid PRIMARY KEY DEFAULT gen_random_uuid(),
  email text UNIQUE NOT NULL,
  password text NOT NULL,
  full_name text NOT NULL,
  phone text,
  tipo_usuario text NOT NULL, -- 'cliente' o 'empresa'
  created_at timestamp with time zone DEFAULT now()
);


-- Eliminada tabla duplicada de servicios

-- Eliminada tabla duplicada de órdenes

CREATE TABLE negocios (
  id uuid PRIMARY KEY DEFAULT uuid_generate_v4(),
  nombre text NOT NULL,
  descripcion text,
  telefono_contacto text,
  logo_url text,
  portada_url text,
  owner_id uuid REFERENCES users(id), -- usuario tipo 'empresa'
  activo boolean DEFAULT true
);

CREATE TABLE perfiles (
  id uuid PRIMARY KEY DEFAULT uuid_generate_v4(),
  user_id uuid REFERENCES users(id),
  nombre text,
  telefono text,
  avatar_url text
);

CREATE TABLE servicios (
  id uuid PRIMARY KEY DEFAULT uuid_generate_v4(),
  negocio_id uuid REFERENCES negocios(id),
  nombre text NOT NULL,
  precio numeric,
  descripcion text
);


CREATE TABLE pedidos (
  id uuid PRIMARY KEY DEFAULT uuid_generate_v4(),
  cliente_id uuid REFERENCES users(id),
  negocio_id uuid REFERENCES negocios(id),
  fecha date,
  direccion text,
  estado text DEFAULT 'pendiente',
  servicio text,
  creado_en timestamp with time zone DEFAULT now()
);


create extension if not exists "uuid-ossp";
