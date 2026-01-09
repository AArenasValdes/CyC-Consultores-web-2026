import type { ImageMetadata } from "astro";

export type Especialidad = {
  id: string;
  title: string;
  shortDesc: string;
  image: ImageMetadata ;  // 👈 acepta string o imagen optimizada
  target?: string;
  benefits: string[];
  featured: boolean;
};