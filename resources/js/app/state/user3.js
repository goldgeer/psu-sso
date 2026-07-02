import { PersisState } from "./base_storage";

class UserStore extends PersisState {}

export const user = new UserStore();
