import { TestBed } from '@angular/core/testing';

import { HistoUrbaService } from './histo-urba.service';

describe('HistoUrbaService', () => {
  let service: HistoUrbaService;

  beforeEach(() => {
    TestBed.configureTestingModule({});
    service = TestBed.inject(HistoUrbaService);
  });

  it('should be created', () => {
    expect(service).toBeTruthy();
  });
});
