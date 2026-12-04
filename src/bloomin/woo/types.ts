/** Product data computed in PHP (includes/class-woo.php, Woo::product()). */
export interface ProductData {
  id: number;
  type: string;
  name: string;
  link: string;
  image: string;
  price: string;
  purchasable: boolean;
  inStock: boolean;
  simple: boolean;
  stock: number | null;
  saleEnd: number | null;
  rating: number;
  reviews: number;
  /** Number of reviews per star, from 5 to 1. */
  stars: number[];
}
