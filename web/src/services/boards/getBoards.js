/* ---------------------------------
 * Função que faz uma requisição e
 * busca todos os boards com seus
 * respectivos detalhes (cards, tasks).
 * ---------------------------------
 *
 */

import api from "@/services/api";

const getBoards = async () => {
  try {
    const response = await api.get("/boards/details");
    const data = response.data ?? [];

    if (data.length) {
      return data;
    }

  } catch (error) {
    console.error(error);
    return [];
  }
}

export { getBoards };
